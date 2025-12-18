function createSlider(sliderId) {
    const slider = document.getElementById(sliderId);
    const wrapper = document.getElementById(`${sliderId}-wrapper`);
    const leftBtn = document.getElementById(`${sliderId}-left`);
    const rightBtn = document.getElementById(`${sliderId}-right`);
    const bullets = document.getElementById(`${sliderId}-bullets`);
    
    if (!slider || !wrapper || !leftBtn || !rightBtn) {
        console.log(`عناصر السلايدر ${sliderId} غير موجودة`);
        return;
    }
    
    const cards = slider.querySelectorAll('.card');
    let currentIndex = 0;

    // احصل على قيمة gap من CSS (px)
    function getGap() {
        const style = window.getComputedStyle(slider);
        let gap = style.gap || style.columnGap || '0px';
        if (gap.endsWith('rem')) {
            // دعم rem
            const rem = parseFloat(gap);
            return rem * parseFloat(getComputedStyle(document.documentElement).fontSize);
        } else if (gap.endsWith('px')) {
            return parseFloat(gap);
        } else {
            return 0;
        }
    }
    
    function getCardsToShow() {
        const width = window.innerWidth;
        if (width < 640) return 1;
        if (width < 1024) return 2;
        return 3;
    }
    
    function updateSlider() {
        const cardsToShow = getCardsToShow();
        const maxIndex = Math.max(0, cards.length - cardsToShow);
        currentIndex = Math.max(0, Math.min(currentIndex, maxIndex));

        // إذا كان عدد البطاقات أقل من أو يساوي عدد المعروض، لا يوجد تمرير
        if (cards.length <= cardsToShow) {
            slider.style.transform = 'translateX(0px)';
            leftBtn.disabled = true;
            rightBtn.disabled = true;
            updateBullets(cardsToShow);
            return;
        }
        
        const cardWidth = cards[0] ? cards[0].offsetWidth : 320;
        const gap = getGap();
        const offset = currentIndex * (cardWidth + gap);
        
        slider.style.transform = `translateX(-${offset}px)`;
        
        // تحديث حالة الأزرار
        leftBtn.disabled = currentIndex === 0;
        rightBtn.disabled = currentIndex >= maxIndex;
        
        // تحديث النقاط
        updateBullets(cardsToShow);
    }
    
    function updateBullets(cardsToShow) {
        if (!bullets) return;
        
        bullets.innerHTML = '';
        const numBullets = Math.ceil(cards.length / cardsToShow);
        const activeBulletIndex = Math.floor(currentIndex / cardsToShow);
        
        for (let i = 0; i < numBullets; i++) {
            const dot = document.createElement('span');
            dot.className = `inline-block w-3 h-3 rounded-full mx-1 cursor-pointer transition-colors ${
                i === activeBulletIndex ? 'bg-blue-500' : 'bg-gray-300 hover:bg-gray-400'
            }`;
            dot.onclick = () => {
                currentIndex = i * cardsToShow;
                updateSlider();
            };
            bullets.appendChild(dot);
        }
    }
    
    // أحداث الأزرار
    leftBtn.onclick = () => {
        if (currentIndex > 0) {
            currentIndex--;
            updateSlider();
        }
    };
    
    rightBtn.onclick = () => {
        const cardsToShow = getCardsToShow();
        const maxIndex = cards.length - cardsToShow;
        if (currentIndex < maxIndex) {
            currentIndex++;
            updateSlider();
        }
    };
    
    // تحديث عند تغيير حجم النافذة
    window.addEventListener('resize', updateSlider);
    
    // التهيئة الأولى
    updateSlider();
}

document.addEventListener('DOMContentLoaded', function() {
    // إنشاء جميع السلايدرز
    const sliders = ['doctors-slider', 'clinics-slider', 'departments-slider'];
    sliders.forEach(sliderId => {
        createSlider(sliderId);
    });
}); 