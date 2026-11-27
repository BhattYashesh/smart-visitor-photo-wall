// (() => {
//     const wall = document.getElementById('photoWall');
//     if (!wall) return;
//     const welcome = document.getElementById('welcomeState');
//     const stage = document.getElementById('slideStage');
//     const image = document.getElementById('currentSlide');
//     const loading = document.getElementById('wallLoading');
//     let photos = [];
//     let index = 0;
//     let timer = null;
//     let duration = Number(wall.dataset.duration || 5000);

//     function showWelcome() {
//         welcome.classList.remove('d-none');
//         stage.classList.add('d-none');
//         loading.classList.add('d-none');
//         if (timer) clearTimeout(timer);
//     }
//     function showSlide() {
//         if (!photos.length) return showWelcome();
//         welcome.classList.add('d-none');
//         loading.classList.add('d-none');
//         stage.classList.remove('d-none');
//         image.classList.remove('visible');
//         const photo = photos[index % photos.length];
//         const preload = new Image();
//         preload.onload = () => {
//             image.src = photo.src;
//             requestAnimationFrame(() => image.classList.add('visible'));
//             if (timer) clearTimeout(timer);
//             timer = setTimeout(() => {
//                 index = (index + 1) % photos.length;
//                 showSlide();
//             }, duration);
//         };
//         preload.onerror = () => {
//             index = (index + 1) % photos.length;
//             if (photos.length) setTimeout(showSlide, 500);
//             else showWelcome();
//         };
//         preload.src = photo.src;
//     }
//     async function refresh() {
//         try {
//             const response = await fetch('api/slideshow-feed.php?ts=' + Date.now(), { cache: 'no-store' });
//             if (!response.ok) throw new Error('Feed unavailable');
//             const data = await response.json();
//             const previousId = photos[index]?.id;
//             photos = Array.isArray(data.photos) ? data.photos : [];
//             duration = Number(data.duration || 5000);
//             if (!photos.length || !data.enabled) return showWelcome();
//             const sameIndex = photos.findIndex(p => p.id === previousId);
//             index = sameIndex >= 0 ? sameIndex : Math.min(index, photos.length - 1);
//             if (stage.classList.contains('d-none')) showSlide();
//         } catch (error) {
//             if (!photos.length) showWelcome();
//         }
//     }
//     refresh();
//     setInterval(refresh, 10000);
//     // Re-check periodically; a changed approved-photo list is picked up automatically.
// })();

(() => {
    const wall = document.getElementById('photoWall');
    if (!wall) return;

    const welcome = document.getElementById('welcomeState');
    const stage = document.getElementById('slideStage');
    const image = document.getElementById('currentSlide');
    const loading = document.getElementById('wallLoading');

    let photos = [];
    let index = 0;
    let timer = null;
    let duration = Number(wall.dataset.duration || 5000);
    let isLoading = false;

    function showWelcome() {
        welcome.classList.remove('d-none');
        stage.classList.add('d-none');
        loading.classList.add('d-none');

        if (timer) clearTimeout(timer);
        isLoading = false;
    }

    function showSlide() {
        if (!photos.length) {
            showWelcome();
            return;
        }

        if (isLoading) return;
        isLoading = true;

        welcome.classList.add('d-none');
        loading.classList.add('d-none');
        stage.classList.remove('d-none');

        image.classList.remove('visible');

        const photo = photos[index % photos.length];

        console.log("Loading slideshow photo:", photo.src);

        const preload = new Image();

        preload.onload = () => {
            image.src = preload.src;
            image.classList.add('visible');

            isLoading = false;

            if (timer) clearTimeout(timer);

            timer = setTimeout(() => {
                index = (index + 1) % photos.length;
                showSlide();
            }, duration);
        };

        preload.onerror = () => {
            console.error("PHOTO LOADING FAILED:", photo.src);

            isLoading = false;

            index = (index + 1) % photos.length;

            if (photos.length > 0) {
                setTimeout(showSlide, 1000);
            } else {
                showWelcome();
            }
        };

        preload.src = photo.src;
    }

    async function refresh() {
        try {
            const response = await fetch(
                'api/slideshow-feed.php?ts=' + Date.now(),
                { cache: 'no-store' }
            );

            if (!response.ok) {
                throw new Error('Feed unavailable: ' + response.status);
            }

            const data = await response.json();

            const previousId = photos[index]?.id;

            photos = Array.isArray(data.photos) ? data.photos : [];

            duration = Number(data.duration || 5000);

            if (!photos.length || !data.enabled) {
                showWelcome();
                return;
            }

            const sameIndex = photos.findIndex(
                p => p.id === previousId
            );

            index = sameIndex >= 0
                ? sameIndex
                : Math.min(index, photos.length - 1);

            if (stage.classList.contains('d-none')) {
                showSlide();
            }

        } catch (error) {
            console.error("Slideshow refresh error:", error);

            if (!photos.length) {
                showWelcome();
            }
        }
    }

    refresh();

    setInterval(refresh, 10000);

})();
