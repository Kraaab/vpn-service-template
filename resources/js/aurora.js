// A ribbon is a family of Bézier curves between two paths on a 1000 × 200 artboard.
export default function drawAurora(canvas) {
    const scale = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = canvas.clientWidth * scale;
    canvas.height = canvas.clientHeight * scale;
    const c = canvas.getContext('2d');
    c.scale(canvas.width / 1000, canvas.height / 200);
    c.globalCompositeOperation = 'lighter';

    const ribbon = (from, to, rgb, density, strength) => {
        for (let i = 0; i <= density; i++) {
            const t = i / density;
            const p = from.map((a, j) => a + (to[j] - a) * t);
            const intensity = strength * (0.28 + 0.72 * (1 - t) ** 3);
            c.beginPath();
            c.moveTo(p[0], p[1]);
            for (let j = 2; j < p.length; j += 6) c.bezierCurveTo(...p.slice(j, j + 6));
            c.strokeStyle = 'rgba(' + rgb + ',' + intensity + ')';
            c.lineWidth = i === 0 ? 1.15 : 0.58;
            c.stroke();
        }
    };
    ribbon(
        [210, 218, 470, 216, 542, 22, 730, 87, 870, 135, 878, 234, 1070, 35],
        [210, 268, 510, 258, 530, 108, 715, 155, 880, 198, 911, 100, 1070, 178],
        '55,130,236',
        48,
        0.54,
    );
    ribbon(
        [290, 96, 473, 34, 560, 184, 738, 128, 839, 95, 884, -29, 1030, -18],
        [290, 210, 495, 255, 555, 42, 728, 85, 880, 117, 895, 62, 1030, 25],
        '20,163,165',
        55,
        0.54,
    );
    ribbon(
        [290, 214, 496, 87, 618, 235, 782, 64, 862, -19, 919, 86, 1040, -37],
        [290, 262, 503, 163, 656, 3, 822, 86, 923, 137, 958, 77, 1040, 52],
        '54,215,164',
        68,
        0.68,
    );
    ribbon(
        [210, 196, 434, 221, 603, 58, 762, 90, 928, 124, 968, 181, 1080, -25],
        [210, 233, 478, 126, 576, 43, 777, 149, 910, 222, 960, 130, 1080, 110],
        '18,185,173',
        36,
        0.44,
    );
    let seed = 41;
    const rand = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    for (let i = 0; i < 430; i++) {
        const x = 340 + rand() * 660,
            y = rand() * 200;
        c.fillStyle = 'rgba(126,255,230,' + rand() * 0.7 + ')';
        c.beginPath();
        c.arc(x, y, rand() ** 3 * 1.05 + 0.2, 0, Math.PI * 2);
        c.fill();
    }
}
