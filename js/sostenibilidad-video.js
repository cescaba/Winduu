document.addEventListener('DOMContentLoaded', function () {
    const videoContainer = document.querySelector('.js-video-container');
    if (!videoContainer) return;

    const video = videoContainer.querySelector('.js-video-player');
    const playBtn = videoContainer.querySelector('.js-video-control');
    const progressCircle = videoContainer.querySelector('.js-video-progress');
    const overlay = videoContainer.querySelector('.js-video-overlay');
    const controlIcon = videoContainer.querySelector('.sost-video__control-icon');

    const radius = 45;
    const circumference = 2 * Math.PI * radius;

    // Set initial stroke dasharray
    if (progressCircle) {
        progressCircle.style.strokeDasharray = `${circumference} ${circumference}`;
        progressCircle.style.strokeDashoffset = circumference;
    }

    function setProgress(percent) {
        if (!progressCircle) return;
        const offset = circumference - (percent / 100 * circumference);
        progressCircle.style.strokeDashoffset = offset;
    }

    function togglePlay() {
        if (video.paused) {
            video.play();
            videoContainer.classList.add('is-playing');
            updateIcon(true);
        } else {
            video.pause();
            videoContainer.classList.remove('is-playing');
            updateIcon(false);
        }
    }

    function updateIcon(isPlaying) {
        if (!controlIcon) return;
        if (isPlaying) {
            controlIcon.innerHTML = `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>`;
        } else {
            controlIcon.innerHTML = `<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>`;
        }
    }

    playBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        togglePlay();
    });

    videoContainer.addEventListener('click', function () {
        togglePlay();
    });

    video.addEventListener('timeupdate', function () {
        const percent = (video.currentTime / video.duration) * 100;
        setProgress(percent);
    });

    video.addEventListener('ended', function () {
        videoContainer.classList.remove('is-playing');
        updateIcon(false);
        setProgress(0);
    });
});
