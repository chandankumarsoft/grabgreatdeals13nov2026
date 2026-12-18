<?php if (! empty($product_reels)) { ?>
<section class="ggd-reel-section" id="product-reels-gallery" aria-labelledby="ggd-reel-heading">
    <div class="container">
        <div class="ggd-reel-heading">
            <h2 id="ggd-reel-heading">Product Reels</h2>
            <div class="ggd-reel-actions">
                <button type="button" class="ggd-reel-autoplay-toggle" data-reel-autoplay-toggle aria-label="Pause reel autoplay">Pause autoplay</button>
                <div class="ggd-reel-controls">
                    <button type="button" class="ggd-reel-scroll" data-reel-scroll="-1" aria-label="Previous reels">&lsaquo;</button>
                    <button type="button" class="ggd-reel-scroll" data-reel-scroll="1" aria-label="Next reels">&rsaquo;</button>
                </div>
            </div>
        </div>
        <div class="ggd-reel-track" data-reel-track>
            <?php foreach ($product_reels as $index => $reel) {
                $reelFileName = basename((string) $reel->video_name);
                $reelExtension = strtolower(pathinfo($reelFileName, PATHINFO_EXTENSION));
                $reelMimeType = $reelExtension === 'webm' ? 'video/webm' : 'video/mp4';
                $reelUrl = base_url('video/reels/' . rawurlencode($reelFileName));
            ?>
                <article class="ggd-reel-card">
                    <button
                        type="button"
                        class="ggd-reel-card__media"
                        data-reel-open
                        data-video="<?php echo esc($reelUrl); ?>"
                        aria-label="Play reel <?php echo (int) ($index + 1); ?>"
                    >
                        <video muted playsinline loop preload="none">
                            <source src="<?php echo esc($reelUrl); ?>" type="<?php echo esc($reelMimeType); ?>">
                        </video>
                        <span class="ggd-reel-card__play" aria-hidden="true"><i class="fa fa-play"></i></span>
                    </button>
                </article>
            <?php } ?>
        </div>
    </div>
</section>

<div class="ggd-reel-modal" data-reel-modal hidden>
    <div class="ggd-reel-modal__backdrop" data-reel-close></div>
    <div class="ggd-reel-modal__dialog" role="dialog" aria-modal="true" aria-label="Product reel viewer">
        <button type="button" class="ggd-reel-modal__close" data-reel-close aria-label="Close reels">&times;</button>
        <button type="button" class="ggd-reel-modal__arrow ggd-reel-modal__arrow--previous" data-reel-previous aria-label="Previous reel">&lsaquo;</button>
        <div class="ggd-reel-modal__video">
            <video data-reel-player controls playsinline muted loop preload="auto"></video>
            <button type="button" class="ggd-reel-modal__play" data-reel-play hidden>Tap to play</button>
            <button type="button" class="ggd-reel-modal__mute" data-reel-mute aria-pressed="false">Turn sound on</button>
        </div>
        <button type="button" class="ggd-reel-modal__arrow ggd-reel-modal__arrow--next" data-reel-next aria-label="Next reel">&rsaquo;</button>
    </div>
</div>

<style>
    .ggd-reel-section {
        padding: 38px 0 46px;
        background: #f7f8f8;
    }
    .ggd-reel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .ggd-reel-heading h2 {
        margin: 0;
        color: #222;
        font-size: 28px;
    }
    .ggd-reel-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ggd-reel-autoplay-toggle {
        padding: 9px 14px;
        border: 1px solid #009698;
        border-radius: 22px;
        background: #fff;
        color: #007f81;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .ggd-reel-controls {
        display: flex;
        gap: 8px;
    }
    .ggd-reel-controls[hidden] {
        display: none;
    }
    .ggd-reel-scroll,
    .ggd-reel-modal__arrow {
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #222;
        box-shadow: 0 2px 10px rgba(0,0,0,.16);
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
    }
    .ggd-reel-track {
        display: flex;
        gap: 16px;
        overflow-x: auto;
        padding: 2px 2px 12px;
        scroll-behavior: smooth;
        scrollbar-width: thin;
    }
    .ggd-reel-card {
        flex: 0 0 220px;
    }
    .ggd-reel-card__media {
        position: relative;
        display: block;
        width: 100%;
        aspect-ratio: 9 / 16;
        padding: 0;
        overflow: hidden;
        border: 0;
        border-radius: 12px;
        background: #111;
        cursor: pointer;
    }
    .ggd-reel-card__media video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ggd-reel-card__media.is-playing .ggd-reel-card__play {
        display: none;
    }
    .ggd-reel-card__play {
        position: absolute;
        top: 50%;
        left: 50%;
        display: grid;
        place-items: center;
        width: 54px;
        height: 54px;
        transform: translate(-50%, -50%);
        border-radius: 50%;
        background: rgba(0,0,0,.58);
        color: #fff;
        font-size: 20px;
    }
    .ggd-reel-modal[hidden] {
        display: none;
    }
    .ggd-reel-modal {
        position: fixed;
        z-index: 100000;
        inset: 0;
        display: grid;
        place-items: center;
        padding: 20px;
    }
    .ggd-reel-modal__backdrop {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,.86);
    }
    .ggd-reel-modal__dialog {
        position: relative;
        z-index: 1;
        width: min(100%, 480px);
        max-height: calc(100vh - 40px);
    }
    .ggd-reel-modal__video {
        position: relative;
        display: grid;
        place-items: center;
        overflow: hidden;
        border-radius: 12px;
        background: #000;
    }
    .ggd-reel-modal__video video {
        display: block;
        width: 100%;
        max-height: calc(100vh - 40px);
        aspect-ratio: 9 / 16;
        object-fit: contain;
    }
    .ggd-reel-modal__close {
        position: absolute;
        z-index: 2;
        top: 10px;
        right: 10px;
        display: grid;
        place-items: center;
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 50%;
        background: #fff;
        color: #222;
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
    }
    .ggd-reel-modal__arrow {
        position: absolute;
        z-index: 2;
        top: 50%;
        transform: translateY(-50%);
    }
    .ggd-reel-modal__arrow--previous { left: 10px; }
    .ggd-reel-modal__arrow--next { right: 10px; }
    .ggd-reel-modal__play,
    .ggd-reel-modal__mute {
        position: absolute;
        z-index: 2;
        padding: 8px 12px;
        border: 0;
        border-radius: 20px;
        background: rgba(0,0,0,.72);
        color: #fff;
        cursor: pointer;
    }
    .ggd-reel-modal__mute {
        top: 12px;
        left: 12px;
    }
    .ggd-reel-modal__play {
        right: auto;
        bottom: 50%;
        left: 50%;
        transform: translate(-50%, 50%);
    }
    body.ggd-reel-modal-open {
        overflow: hidden;
    }
    @media (max-width: 700px) {
        .ggd-reel-section { padding: 28px 0 34px; }
        .ggd-reel-heading h2 { font-size: 24px; }
        .ggd-reel-heading { flex-wrap: wrap; gap: 10px; }
        .ggd-reel-actions { margin-left: auto; gap: 6px; }
        .ggd-reel-autoplay-toggle { padding: 8px 10px; font-size: 12px; }
        .ggd-reel-card { flex-basis: 175px; }
        .ggd-reel-modal { padding: 10px; }
        .ggd-reel-modal__dialog { width: min(100%, 440px); }
        .ggd-reel-modal__video video {
            width: auto;
            max-width: 100%;
            height: min(88vh, 760px);
        }
        .ggd-reel-modal__arrow--previous { left: 8px; }
        .ggd-reel-modal__arrow--next { right: 8px; }
    }
</style>

<script>
    (function () {
        var root = document.getElementById('product-reels-gallery');
        var modal = document.querySelector('[data-reel-modal]');
        if (!root || !modal) {
            return;
        }

        var cards = Array.prototype.slice.call(root.querySelectorAll('[data-reel-open]'));
        var track = root.querySelector('[data-reel-track]');
        var scrollControls = root.querySelector('.ggd-reel-controls');
        var autoplayControl = root.querySelector('[data-reel-autoplay-toggle]');
        var player = modal.querySelector('[data-reel-player]');
        var playFallback = modal.querySelector('[data-reel-play]');
        var currentIndex = 0;
        var opener = null;
        var autoplayEnabled = true;
        var autoplayObserver = null;
        var visibilityRatios = new Map();

        function updateScrollControls() {
            scrollControls.hidden = cards.length < 2;
        }

        function updateAutoplayControl() {
            autoplayControl.textContent = autoplayEnabled ? 'Pause autoplay' : 'Resume autoplay';
            autoplayControl.setAttribute('aria-label', autoplayEnabled ? 'Pause reel autoplay' : 'Resume reel autoplay');
        }

        function pauseCardVideos() {
            cards.forEach(function (card) {
                var video = card.querySelector('video');
                if (video) {
                    video.pause();
                }
            });
        }

        function playCardVideo(video) {
            if (!video || !video.paused) {
                return;
            }
            video.muted = true;
            var playback = video.play();
            if (playback && typeof playback.catch === 'function') {
                playback.catch(function () {
                    video.pause();
                });
            }
        }

        function resumeVisibleCard() {
            if (!autoplayEnabled || !modal.hidden) {
                return;
            }
            if (!autoplayObserver) {
                if (cards.length) {
                    playCardVideo(cards[0].querySelector('video'));
                }
                return;
            }
            cards.forEach(function (card) {
                autoplayObserver.unobserve(card);
                autoplayObserver.observe(card);
            });
        }

        cards.forEach(function (card) {
            var video = card.querySelector('video');
            if (video) {
                video.addEventListener('play', function () {
                    card.classList.add('is-playing');
                });
                video.addEventListener('pause', function () {
                    card.classList.remove('is-playing');
                });
            }
        });

        if ('IntersectionObserver' in window) {
            autoplayObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    visibilityRatios.set(entry.target, entry.isIntersecting ? entry.intersectionRatio : 0);
                });

                var activeCard = null;
                var highestRatio = 0.6;
                cards.forEach(function (card) {
                    var ratio = visibilityRatios.get(card) || 0;
                    if (ratio > highestRatio) {
                        highestRatio = ratio;
                        activeCard = card;
                    }
                });

                cards.forEach(function (card) {
                    var video = card.querySelector('video');
                    if (!video) {
                        return;
                    }
                    if (autoplayEnabled && modal.hidden && card === activeCard) {
                        playCardVideo(video);
                    } else {
                        video.pause();
                    }
                });
            }, {
                root: track,
                threshold: [0, 0.6, 1]
            });
            cards.forEach(function (card) {
                autoplayObserver.observe(card);
            });
        } else {
            resumeVisibleCard();
        }

        function setReel(index) {
            currentIndex = (index + cards.length) % cards.length;
            var videoUrl = cards[currentIndex].getAttribute('data-video');
            player.pause();
            player.src = videoUrl;
            player.muted = true;
            playFallback.hidden = true;
            playFallback.textContent = 'Tap to play';
            modal.querySelector('[data-reel-mute]').textContent = 'Turn sound on';
            modal.querySelector('[data-reel-mute]').setAttribute('aria-pressed', 'false');
            player.onloadeddata = function () {
                var playback = player.play();
                if (playback && typeof playback.catch === 'function') {
                    playback.catch(function () {
                        playFallback.hidden = false;
                    });
                }
            };
            player.load();
        }

        function openReel(index, trigger) {
            opener = trigger;
            pauseCardVideos();
            modal.hidden = false;
            document.body.classList.add('ggd-reel-modal-open');
            setReel(index);
            modal.querySelector('.ggd-reel-modal__close').focus();
        }

        function closeReel() {
            player.pause();
            player.removeAttribute('src');
            player.load();
            modal.hidden = true;
            document.body.classList.remove('ggd-reel-modal-open');
            resumeVisibleCard();
            if (opener) {
                opener.focus();
            }
        }

        cards.forEach(function (card, index) {
            card.addEventListener('click', function () {
                openReel(index, card);
            });
        });

        root.querySelectorAll('[data-reel-scroll]').forEach(function (button) {
            button.addEventListener('click', function () {
                track.scrollBy({
                    left: Number(button.getAttribute('data-reel-scroll')) * track.clientWidth * 0.8,
                    behavior: 'smooth'
                });
            });
        });
        autoplayControl.addEventListener('click', function () {
            autoplayEnabled = !autoplayEnabled;
            updateAutoplayControl();
            if (autoplayEnabled) {
                resumeVisibleCard();
            } else {
                pauseCardVideos();
            }
        });
        updateScrollControls();
        updateAutoplayControl();
        window.addEventListener('resize', updateScrollControls);

        modal.querySelectorAll('[data-reel-close]').forEach(function (button) {
            button.addEventListener('click', closeReel);
        });
        modal.querySelector('[data-reel-previous]').addEventListener('click', function () {
            setReel(currentIndex - 1);
        });
        modal.querySelector('[data-reel-next]').addEventListener('click', function () {
            setReel(currentIndex + 1);
        });
        modal.querySelector('[data-reel-mute]').addEventListener('click', function (event) {
            player.muted = !player.muted;
            event.currentTarget.textContent = player.muted ? 'Turn sound on' : 'Mute video';
            event.currentTarget.setAttribute('aria-pressed', player.muted ? 'false' : 'true');
        });
        playFallback.addEventListener('click', function () {
            player.play().then(function () {
                playFallback.hidden = true;
            }).catch(function () {
                playFallback.textContent = 'Unable to play this reel';
            });
        });
        document.addEventListener('keydown', function (event) {
            if (modal.hidden) {
                return;
            }
            if (event.key === 'Escape') {
                closeReel();
            } else if (event.key === 'ArrowLeft') {
                setReel(currentIndex - 1);
            } else if (event.key === 'ArrowRight') {
                setReel(currentIndex + 1);
            }
        });
    })();
</script>
<?php } ?>
