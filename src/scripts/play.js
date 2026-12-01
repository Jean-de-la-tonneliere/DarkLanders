$(document).on('click', '[id^="player-"]', function () {

    let idGen = (this.id).replace("player-", "")
    const pauser = document.getElementById("pauser-" + idGen);
    this.style.display = "none";
    pauser.style.display = "block";

    let songPath = document.getElementById("audio-" + idGen); 
    songPath.play();
});


$(document).on('click', '[id^="pauser-"]', function () {

    let idGen = (this.id).replace("pauser-", "")
    const player = document.getElementById("player-" + idGen);
    this.style.display = "none";
    player.style.display = "block";
    
    let songPath = document.getElementById("audio-" + idGen); 
    songPath.pause();
});
