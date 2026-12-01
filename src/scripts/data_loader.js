function load_data() {
    $('#loader').removeClass('d-none');

    const song_table = $('#song-list-content');
    const concert_list = $('#future-concerts-content');
    const carousel_inner = $('#past-concerts-content');
    const indicators = $('#past-concerts-indicators');
    const recording_url_basename = "../../assets/recordings/";

    song_table.find('tbody').empty();
    concert_list.empty();
    carousel_inner.empty();
    indicators.empty();

    setTimeout(() => {

        $.ajax({
            // JSON FILE URL
            url: '../api/update_concerts.php',
            dataType: 'json',
            cache: false,
            error: err => {
                console.log(err);
                alert("An error occured");
                $('#loader').addClass('d-none');
            },
            // Succes Function
            success: async function (resp) {
                const musicSet = resp['music-set'];
                const concerts = resp['concerts'];

                if (musicSet && Object.keys(musicSet).length > 0) {

                    for (const song of Object.values(musicSet)) {
                        let tr = $('<tr>');

                        tr.append('<th scope="row" class="text-center">' + song.title + '</th>');
                        tr.append('<td class="text-center">' + song.artist + '</td>');

                        const exists = await checkRecording(song.title);
                        let parsedTitle = parseTitle(song.title);

                        if (exists) {
                            tr.append('<audio id="audio-' + parsedTitle +'"><source src = "' + recording_url_basename + parsedTitle + '.wav" type = "audio/wav"> \
                                Your browser does not support the audio element.</audio> \
                                <td class="text-center"> \
                                    <a role="button" style="z-index: -1;" id="player-' + parsedTitle +'"><i class="fa fa-play"></i></a> \
                                    <a role="button" style="display:none; z-index: -1;" id="pauser-' + parsedTitle +'"><i class="fa fa-pause"></i></a> \
                                </td>');
                        } else {
                            tr.append('<td class="text-center"></td>');
                        }

                        song_table.find('tbody').append(tr);
                    }
                } else {
                    // If returned json data is empty
                    var tr = $('<tr>');
                    tr.append('<th class="py-1 px-2 text-center">Aucune donnée trouvée</th>');
                    song_table.find('tbody').append(tr);
                }
                $('#loader').addClass('d-none')

                if (concerts && Object.keys(concerts).length > 0) {

                    const pastConcerts = concerts['past'];
                    const futureConcerts = concerts['tocome'];

                    if (pastConcerts && Object.keys(pastConcerts).length > 0) {

                        const indicators = $('#past-concerts-indicators');

                        // Empty previous content
                        carousel_inner.empty();
                        indicators.empty();

                        Object.entries(pastConcerts).forEach(function (entry, index) {

                            const date = entry[0];
                            const detail = entry[1];

                            // Create carousel item
                            const carousel_item_div = $('<div>', {
                                class: 'carousel-item' + (index === 0 ? ' active' : ''),
                            });

                            // Create media wrapper
                            const mediaWrapper = $('<div class="ratio ratio-16x9"></div>');

                            if (detail.url === "") {

                                $('<img>', {
                                    src: detail.alt_url,
                                    class: 'rounded',
                                    alt: detail.title
                                }).appendTo(mediaWrapper);

                            } else {

                                $('<iframe>', {
                                    src: detail.url,
                                    class: 'rounded',
                                    title: detail.title,
                                    allow: 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share',
                                    referrerpolicy: 'strict-origin-when-cross-origin',
                                    allowfullscreen: true
                                }).appendTo(mediaWrapper);

                            }

                            carousel_item_div.append(mediaWrapper);

                            // Store concert information
                            carousel_item_div.attr('data-title', detail.title + ' - ' + convertDate(date));
                            carousel_item_div.attr('data-description', detail.description);

                            carousel_inner.append(carousel_item_div);

                            // Generate indicator
                            const indicator = $('<button>', {
                                type: 'button',
                                'data-bs-target': '#carouselCaptions',
                                'data-bs-slide-to': index,
                                'aria-label': 'Slide ' + (index + 1)
                            });

                            if (index === 0) {
                                indicator.addClass('active');
                                indicator.attr('aria-current', 'true');
                            }

                            indicators.append(indicator);

                        });

                        // Initialize caption with first slide
                        updateCarouselCaption();
                        const carouselElement = document.getElementById('carouselCaptions');

                        // Get or create Bootstrap carousel instance
                        bootstrap.Carousel.getOrCreateInstance(carouselElement, {
                            interval: false,
                            ride: false,
                            wrap: true
                        });

                    } else {

                        carousel_inner.empty();
                        carousel_inner.append(
                            '<h5>Aucun concert passé, revenez à une date ultérieure !</h5>'
                        );

                    }
                    if (futureConcerts && Object.keys(futureConcerts).length > 0) {
                        Object.entries(futureConcerts).forEach(function (entry) {
                            var date = entry[0];
                            var detail = entry[1];
                            var a_list = $('<li class="list-group-item list-group-item" aria-current="true"></li>');
                            var detail_div = $('<div class="d-flex w-100"></div>')

                            a_list.append('<h5 class="mb-1">' + detail.title + '</h5>')
                            detail_div.append('<img src=' + detail.alt_url + ' class="rounded" style="width:15%" >')
                            detail_div.append('<div class="d-flex flex-column p-2"><p class="mb-1">' + detail.description + '<p><small> Adresse : ' + detail.location + ' <br>Le ' + convertDate(date) + ' à ' + detail.time + ' heure.</small></div>')

                            a_list.append(detail_div);
                            concert_list.append(a_list);
                        })
                    }
                    else {
                        var h5 = $('<h5>Aucun concert à venir, revenez à une date ultérieure !</h5>');
                        concert_list.append(h5);
                    }

                }
            }
        })
    }, 500)
}


$(function () {

    $('#loader').addClass('d-none');

    // Update external caption when slide changes
    $('#carouselCaptions').on('slid.bs.carousel', function () {
        updateCarouselCaption();
    });

    // Initial data loading
    load_data();

    // Listen for changes from dashboard.php
    window.addEventListener('storage', function (event) {

        if (event.key === 'darkLandersDataUpdated') {
            console.log('Dataset updated. Reloading content...');

            load_data();
        }

    });

});

function updateCarouselCaption() {

    const activeSlide = $('#past-concerts-content .carousel-item.active');

    $('#concert-title').text(activeSlide.attr('data-title') || '');

    $('#concert-description').text(
        activeSlide.attr('data-description') || ''
    );

}

function convertDate(stringdate) {
    const options = {
        year: "numeric",
        month: "long",
        day: "numeric",
    };

    let parse = Date.parse(stringdate);
    let date = new Date(parse);

    return date.toLocaleDateString("fr-FR", options);
}

function parseTitle(title) {
    return title.replaceAll(" ", "_").toLowerCase();
}

async function checkRecording(title) {
    let parsed = parseTitle(title);

    const response = await fetch(
        '../api/play_recording.php?title=' + encodeURIComponent(parsed)
    );

    const result = await response.json();
    return result.exists === true;
}