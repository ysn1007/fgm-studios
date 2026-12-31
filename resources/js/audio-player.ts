function formatTime(seconds: number): string {
    if (!Number.isFinite(seconds) || seconds < 0) return '00:00';
    const mins = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
}

export function initAudioPlayers(): void {
    const audio = new Audio();
    audio.preload = 'none';

    let activePlayer: HTMLElement | null = null;
    let activeInitialTime = '00:00';

    const getInitialTime = (player: HTMLElement): string => {
        const timeEl = player.querySelector<HTMLElement>('[data-player-time]');
        if (!timeEl) return '00:00';
        if (!timeEl.dataset.initialTime) {
            timeEl.dataset.initialTime = (timeEl.textContent ?? '00:00').trim() || '00:00';
        }
        return timeEl.dataset.initialTime;
    };

    const resetPlayerUI = (player: HTMLElement | null, restoreTime = '00:00'): void => {
        if (!player) return;

        const icon = player.querySelector<HTMLElement>('[data-player-icon]');
        const progress = player.querySelector<HTMLElement>('[data-player-progress]');
        const time = player.querySelector<HTMLElement>('[data-player-time]');
        const toggle = player.querySelector<HTMLButtonElement>('[data-player-toggle]');

        if (icon) icon.textContent = '▶';
        if (progress) progress.style.width = '0%';
        if (time) time.textContent = restoreTime;
        toggle?.setAttribute('aria-label', 'Track abspielen');
    };

    const setPlayingUI = (player: HTMLElement, isPlaying: boolean): void => {
        const icon = player.querySelector<HTMLElement>('[data-player-icon]');
        const toggle = player.querySelector<HTMLButtonElement>('[data-player-toggle]');

        if (icon) icon.textContent = isPlaying ? '❚❚' : '▶';
        toggle?.setAttribute('aria-label', isPlaying ? 'Track pausieren' : 'Track abspielen');
    };

    document.querySelectorAll<HTMLElement>('[data-audio-player]').forEach((player) => {
        const src = player.dataset.audioSrc;
        const toggle = player.querySelector<HTMLButtonElement>('[data-player-toggle]');
        const progressTrack = player.querySelector<HTMLElement>('[data-player-progress-track]');

        if (!src || !toggle) return;

        // Ausgangslaufzeit aus Blade sichern, damit sie beim Reset erhalten bleibt
        getInitialTime(player);

        toggle.addEventListener('click', () => {
            if (activePlayer === player) {
                if (audio.paused) {
                    void audio.play().catch(() => {
                        resetPlayerUI(player, activeInitialTime);
                        activePlayer = null;
                    });
                    setPlayingUI(player, true);
                } else {
                    audio.pause();
                    setPlayingUI(player, false);
                }
                return;
            }

            // Vorherigen Player zurücksetzen und dessen Blade-Laufzeit wiederherstellen
            resetPlayerUI(activePlayer, activeInitialTime);

            activePlayer = player;
            activeInitialTime = getInitialTime(player);

            audio.src = src;
            setPlayingUI(player, true);

            void audio.play().catch(() => {
                resetPlayerUI(player, activeInitialTime);
                activePlayer = null;
            });
        });

        progressTrack?.addEventListener('click', (event) => {
            if (activePlayer !== player || !Number.isFinite(audio.duration) || audio.duration <= 0) {
                return;
            }

            const rect = progressTrack.getBoundingClientRect();
            const ratio = Math.min(Math.max((event.clientX - rect.left) / rect.width, 0), 1);
            audio.currentTime = ratio * audio.duration;
        });
    });

    audio.addEventListener('timeupdate', () => {
        if (!activePlayer || !Number.isFinite(audio.duration) || audio.duration <= 0) {
            return;
        }

        const progress = activePlayer.querySelector<HTMLElement>('[data-player-progress]');
        const time = activePlayer.querySelector<HTMLElement>('[data-player-time]');
        const percent = (audio.currentTime / audio.duration) * 100;

        if (progress) progress.style.width = `${percent}%`;
        if (time) time.textContent = formatTime(audio.currentTime);
    });

    audio.addEventListener('ended', () => {
        resetPlayerUI(activePlayer, activeInitialTime);
        activePlayer = null;
        activeInitialTime = '00:00';
    });

    audio.addEventListener('error', () => {
        resetPlayerUI(activePlayer, activeInitialTime);
        activePlayer = null;
        activeInitialTime = '00:00';
    });
}