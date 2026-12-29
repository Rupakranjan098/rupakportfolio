<div class="space-y-3">
    <label class="block text-sm font-bold">Project Image (with Adjuster)</label>
    @if(!empty($currentImage))
        <img src="{{ asset('storage/' . $currentImage) }}" alt="Current project image" class="h-24 rounded-lg object-cover border border-white/10">
    @endif
    <input id="project-image-input" type="file" name="image" accept="image/*" class="text-sm block">

    <div id="image-adjuster-box" class="hidden p-4 rounded-2xl bg-[#FAF8F3] dark:bg-[#111110] border border-[#1A1A1A]/15 dark:border-white/15 space-y-3">
        <div class="relative w-full aspect-video overflow-hidden rounded-xl bg-black/80 border border-white/10">
            <img id="adjuster-preview" src="" alt="Preview" class="w-full h-full object-contain origin-center transition-transform duration-75">
        </div>
        <div class="grid sm:grid-cols-3 gap-3 text-xs font-bold">
            <label class="block">
                Zoom: <span id="zoom-val">1.0x</span>
                <input id="adj-zoom" type="range" min="0.4" max="2.5" step="0.05" value="1" class="w-full mt-1 accent-[#B8965A]">
            </label>
            <label class="block">
                Horizontal (X)
                <input id="adj-x" type="range" min="-200" max="200" step="2" value="0" class="w-full mt-1 accent-[#B8965A]">
            </label>
            <label class="block">
                Vertical (Y)
                <input id="adj-y" type="range" min="-200" max="200" step="2" value="0" class="w-full mt-1 accent-[#B8965A]">
            </label>
        </div>
        <button type="button" id="apply-adjust-btn" class="px-4 py-1.5 rounded-full bg-[#B8965A] text-[#1A1A1A] text-xs font-extrabold cursor-pointer">
            Apply Adjustment
        </button>
        <span id="adjust-status" class="text-xs text-emerald-500 font-bold ml-2 hidden">Adjusted &amp; ready to save!</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('project-image-input');
    const box = document.getElementById('image-adjuster-box');
    const preview = document.getElementById('adjuster-preview');
    const zoomEl = document.getElementById('adj-zoom');
    const xEl = document.getElementById('adj-x');
    const yEl = document.getElementById('adj-y');
    const zoomVal = document.getElementById('zoom-val');
    const applyBtn = document.getElementById('apply-adjust-btn');
    const statusEl = document.getElementById('adjust-status');
    let rawImg = null;

    const updatePreview = () => {
        const z = zoomEl.value, x = xEl.value, y = yEl.value;
        zoomVal.textContent = Number(z).toFixed(2) + 'x';
        preview.style.transform = `translate(${x}px, ${y}px) scale(${z})`;
    };

    input?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            rawImg = new Image();
            rawImg.onload = () => {
                preview.src = ev.target.result;
                zoomEl.value = 1; xEl.value = 0; yEl.value = 0;
                updatePreview();
                box.classList.remove('hidden');
                statusEl.classList.add('hidden');
            };
            rawImg.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    [zoomEl, xEl, yEl].forEach(el => el?.addEventListener('input', updatePreview));

    applyBtn?.addEventListener('click', () => {
        if (!rawImg) return;
        const canvas = document.createElement('canvas');
        canvas.width = 1200;
        canvas.height = 675;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#111110';
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        const z = parseFloat(zoomEl.value);
        const ox = parseFloat(xEl.value) * 2;
        const oy = parseFloat(yEl.value) * 2;
        const ratio = Math.min(canvas.width / rawImg.width, canvas.height / rawImg.height) * z;
        const w = rawImg.width * ratio;
        const h = rawImg.height * ratio;
        ctx.drawImage(rawImg, (canvas.width - w) / 2 + ox, (canvas.height - h) / 2 + oy, w, h);

        canvas.toBlob((blob) => {
            const dt = new DataTransfer();
            dt.items.add(new File([blob], 'adjusted-project.jpg', { type: 'image/jpeg' }));
            input.files = dt.files;
            statusEl.classList.remove('hidden');
        }, 'image/jpeg', 0.88);
    });
});
</script>
