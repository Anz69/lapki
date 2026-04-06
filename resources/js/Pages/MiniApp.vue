<script setup>
import { computed, nextTick, onMounted, reactive, ref, watch } from 'vue';
import { gsap } from 'gsap';
import {
    CalendarDaysIcon,
    CheckIcon,
    CheckBadgeIcon,
    ChevronLeftIcon,
    ChevronRightIcon,
    PhotoIcon,
    UserCircleIcon,
} from '@heroicons/vue/24/outline';

const tabs = [
    { key: 'home', label: 'Главная' },
    { key: 'booking', label: 'Запись' },
    { key: 'portfolio', label: 'Портфолио' },
    { key: 'my-bookings', label: 'Мои записи' },
];
const activeTab = ref('home');
const loading = ref(false);
const authHeader = ref('');
const errorText = ref('');

const booking = reactive({
    date: '',
    slot: '',
    nail_shape: '',
    design_type: '',
    design_description: '',
    design_photos: [],
    contact_name: '',
    contact_phone: '',
    contact_telegram: '',
    comment: '',
});

const step = ref(1);
const slots = ref([]);
const portfolio = ref([]);
const myBookings = ref([]);
const stepRootEl = ref(null);
const pawBgEl = ref(null);

const nailShapes = [
    { key: 'almond', label: 'Миндаль' },
    { key: 'oval', label: 'Овал' },
    { key: 'square', label: 'Квадрат' },
    { key: 'soft_square', label: 'Мягкий квадрат' },
    { key: 'stiletto', label: 'Стилет' },
];

const designTypes = [
    { key: 'minimal', label: 'Минимализм', jp: 'ミニマル' },
    { key: 'french', label: 'Френч', jp: 'フレンチ' },
    { key: 'japan', label: 'Японский', jp: '和風' },
    { key: 'korea', label: 'Корейский', jp: '韓国' },
    { key: 'custom', label: 'Авторский', jp: 'オリジナル' },
];

const stepMeta = [
    { title: 'Дата и время', jp: '日付と時間' },
    { title: 'Форма ногтя', jp: '形' },
    { title: 'Дизайн', jp: 'デザイン' },
    { title: 'Контакты', jp: '連絡先' },
    { title: 'Проверка', jp: '確認' },
];

const canNext = computed(() => {
    if (step.value === 1) return Boolean(booking.date && booking.slot);
    if (step.value === 2) return Boolean(booking.nail_shape);
    if (step.value === 3) return Boolean(booking.design_type);
    if (step.value === 4) return Boolean(booking.contact_name && booking.contact_phone);
    return true;
});

const todayIso = () => new Date().toISOString().slice(0, 10);
const days = computed(() => {
    const base = new Date();
    base.setHours(0, 0, 0, 0);
    const result = [];
    for (let i = 0; i < 14; i++) {
        const d = new Date(base);
        d.setDate(base.getDate() + i);
        const iso = d.toISOString().slice(0, 10);
        const wd = d.toLocaleDateString('ru-RU', { weekday: 'short' });
        const dm = d.toLocaleDateString('ru-RU', { day: '2-digit', month: '2-digit' });
        result.push({ iso, wd, dm, isToday: iso === todayIso() });
    }
    return result;
});

const fetchWithAuth = async (url, options = {}) => {
    const headers = {
        'X-Telegram-Init-Data': authHeader.value,
        Accept: 'application/json',
        ...options.headers,
    };

    const response = await fetch(url, { ...options, headers });
    if (!response.ok) {
        const text = await response.text();
        throw new Error(text || 'Request failed');
    }

    return response.json();
};

const fetchSlots = async () => {
    if (!booking.date) return;

    const data = await fetchWithAuth(`/api/availability?date=${booking.date}`);
    slots.value = data.slots;
};

const pickFirstActiveSlot = () => {
    const first = slots.value.find((s) => s.status === 'active');
    if (first) booking.slot = first.time;
};

const fetchPortfolio = async () => {
    const data = await fetchWithAuth('/api/portfolio');
    portfolio.value = data.portfolio ?? [];
};

const fetchMyBookings = async () => {
    const data = await fetchWithAuth('/api/my-bookings');
    myBookings.value = data.bookings ?? [];
};

const submitBooking = async () => {
    loading.value = true;
    errorText.value = '';
    try {
        const fd = new FormData();
        fd.append('start_at', `${booking.date} ${booking.slot}:00`);
        fd.append('nail_shape', booking.nail_shape);
        fd.append('design_type', booking.design_type);
        if (booking.design_description) fd.append('design_description', booking.design_description);
        fd.append('contact_name', booking.contact_name);
        fd.append('contact_phone', booking.contact_phone);
        if (booking.contact_telegram) fd.append('contact_telegram', booking.contact_telegram);
        if (booking.comment) fd.append('comment', booking.comment);
        (booking.design_photos || []).forEach((file) => fd.append('design_photos[]', file));

        await fetchWithAuth('/api/bookings', {
            method: 'POST',
            body: fd,
        });

        step.value = 1;
        activeTab.value = 'my-bookings';
        await fetchMyBookings();
        booking.slot = '';
        booking.nail_shape = '';
        booking.design_type = '';
        booking.design_description = '';
        booking.design_photos = [];
        booking.comment = '';
    } finally {
        loading.value = false;
    }
};

const goTab = async (tabKey) => {
    if (activeTab.value === tabKey) return;
    activeTab.value = tabKey;
    await nextTick();
    gsap.fromTo('.lapki-panel', { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.35, ease: 'power2.out' });
};

watch(step, async () => {
    await nextTick();
    if (!stepRootEl.value) return;
    gsap.fromTo(stepRootEl.value, { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.35, ease: 'power2.out' });
});

onMounted(async () => {
    const tg = window.Telegram?.WebApp;
    tg?.ready();
    tg?.expand();
    authHeader.value = tg?.initData || new URLSearchParams(window.location.search).get('initData') || '';

    if (!booking.date) booking.date = todayIso();
    await fetchSlots();
    pickFirstActiveSlot();

    gsap.from('.lapki-hero', { opacity: 0, y: 20, duration: 0.55, ease: 'power2.out' });
    gsap.from('.lapki-nav', { opacity: 0, y: 10, duration: 0.45, delay: 0.08, ease: 'power2.out' });
    if (pawBgEl.value) {
        gsap.to(pawBgEl.value, { y: 10, x: -6, duration: 3.2, ease: 'sine.inOut', yoyo: true, repeat: -1 });
    }

    await Promise.all([fetchPortfolio(), fetchMyBookings()]);
});
</script>

<template>
    <div class="min-h-dvh bg-white text-black">
        <header class="relative overflow-hidden border-b border-black/10 px-4 pb-7 pt-6">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,#f3bec755,transparent_55%)]"></div>
            <img ref="pawBgEl" :src="'/brand/лапки.png'" class="pointer-events-none absolute -right-16 -top-10 h-60 w-60 rotate-6 opacity-30 blur-sm" alt="" />
            <div class="lapki-hero relative">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs tracking-[0.35em] text-black/70">ДОБРО ПОЖАЛОВАТЬ</p>
                        <p class="mt-1 text-sm tracking-[0.22em]">ЛАПКИ 足跡</p>
                    </div>
                    <div class="text-right leading-tight">
                        <p class="text-xs tracking-[0.25em] text-black/60">いらっしゃいませ</p>
                        <p class="font-jp text-xs text-black/50">美しさは細部に宿る</p>
                    </div>
                </div>
                <h1 class="mt-4 text-3xl font-semibold leading-tight">
                    Нежный маникюр<br />
                    <span class="text-black/70">внимание к деталям</span>
                </h1>
            </div>
        </header>

        <main class="space-y-4 px-4 py-5">
            <nav class="lapki-nav grid grid-cols-4 gap-2 text-[11px]">
                <button
                    v-for="tab in tabs"
                    :key="tab.key"
                    class="rounded-2xl border px-2 py-2 transition-all"
                    :class="activeTab === tab.key ? 'border-black bg-black text-white shadow-sm' : 'border-black/15 bg-white'"
                    @click="goTab(tab.key)"
                >
                    {{ tab.label }}
                </button>
            </nav>

            <section v-if="activeTab === 'home'" class="lapki-panel space-y-4">
                <div class="relative overflow-hidden rounded-3xl border border-black/10 bg-white p-4">
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_20%,#f3bec744,transparent_45%)]"></div>
                    <p class="font-jp text-sm text-black/60">やさしいネイル</p>
                    <p class="mt-2 text-2xl font-semibold">Лёгкий, чистый, аккуратный</p>
                    <p class="mt-1 text-sm text-black/60">Запишитесь в пару кликов — мы подскажем свободные окошки.</p>
                    <div class="mt-4 flex items-end justify-between">
                        <button class="rounded-2xl bg-black px-4 py-3 text-sm text-white" @click="goTab('booking')">Записаться</button>
                        <img :src="'/brand/Котик.png'" alt="cat" class="h-16 object-contain opacity-90" />
                    </div>
                </div>
            </section>

            <section v-if="activeTab === 'booking'" class="lapki-panel space-y-4">
                <div class="relative overflow-hidden rounded-3xl border border-black/10 bg-white p-4">
                    <div class="pointer-events-none absolute inset-0 bg-[linear-gradient(180deg,#f3bec733,transparent_55%)]"></div>
                    <div class="relative mb-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2 text-sm">
                                <CalendarDaysIcon class="h-5 w-5" />
                                <span class="font-medium">Шаг {{ step }} из 5</span>
                            </div>
                            <div class="text-right leading-tight">
                                <p class="text-xs text-black/60">{{ stepMeta[step - 1]?.title }}</p>
                                <p class="font-jp text-[11px] text-black/45">{{ stepMeta[step - 1]?.jp }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex gap-1">
                            <div v-for="i in 5" :key="i" class="h-1.5 flex-1 rounded-full"
                                :class="i <= step ? 'bg-black' : 'bg-black/10'"></div>
                        </div>
                    </div>

                    <div ref="stepRootEl" class="relative">
                        <div v-if="step === 1" class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <button class="rounded-2xl border border-black/15 bg-white px-3 py-2 text-xs" @click="booking.date = days[0].iso; fetchSlots(); pickFirstActiveSlot();">
                                    Сегодня
                                </button>
                                <div class="text-right text-[11px] text-black/60">
                                    <p class="font-jp">空いている時間</p>
                                    <p>Свободные окошки</p>
                                </div>
                            </div>

                            <div class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                                <button
                                    v-for="d in days"
                                    :key="d.iso"
                                    class="min-w-[78px] rounded-2xl border px-3 py-2 text-left transition-all"
                                    :class="booking.date === d.iso ? 'border-black bg-black text-white' : 'border-black/15 bg-white'"
                                    @click="booking.date = d.iso; fetchSlots(); booking.slot = '';"
                                >
                                    <p class="text-[11px] opacity-80">{{ d.wd }}</p>
                                    <p class="text-sm font-semibold">{{ d.dm }}</p>
                                    <p v-if="d.isToday" class="text-[10px] opacity-70">сегодня</p>
                                </button>
                            </div>

                            <div class="flex items-center justify-between">
                                <p class="text-xs text-black/60">Выберите время</p>
                                <button class="rounded-2xl bg-black/5 px-3 py-2 text-xs" @click="pickFirstActiveSlot()">Ближайшее</button>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <button
                                    v-for="slot in slots"
                                    :key="slot.time"
                                    class="rounded-2xl px-2 py-2 text-sm transition-all"
                                    :class="{
                                        'bg-black text-white shadow-sm': booking.slot === slot.time && slot.status === 'active',
                                        'border border-black/15 bg-white hover:border-black/40': slot.status === 'active' && booking.slot !== slot.time,
                                        'bg-[#f3bec755] text-black/70': slot.status === 'booked',
                                        'bg-black/5 text-black/30': slot.status === 'disabled',
                                    }"
                                    :disabled="slot.status !== 'active'"
                                    @click="booking.slot = slot.time"
                                >
                                    {{ slot.time }}
                                </button>
                            </div>

                            <p v-if="slots.length === 0" class="rounded-2xl border border-black/10 bg-black/5 px-3 py-3 text-sm text-black/60">
                                На эту дату нет доступных окон.
                            </p>
                        </div>

                        <div v-else-if="step === 2" class="space-y-3">
                            <p class="text-sm text-black/70">Выберите форму ногтя</p>
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    v-for="shape in nailShapes"
                                    :key="shape.key"
                                    class="rounded-3xl border p-3 text-left transition-all"
                                    :class="booking.nail_shape === shape.label ? 'border-black bg-black text-white' : 'border-black/15 bg-white hover:border-black/40'"
                                    @click="booking.nail_shape = shape.label"
                                >
                                    <p class="text-base font-semibold">{{ shape.label }}</p>
                                    <p class="font-jp mt-1 text-[11px] opacity-70">形</p>
                                </button>
                            </div>
                        </div>

                        <div v-else-if="step === 3" class="space-y-3">
                            <p class="text-sm text-black/70">Выберите стиль</p>
                            <div class="grid grid-cols-2 gap-2">
                                <button
                                    v-for="d in designTypes"
                                    :key="d.key"
                                    class="relative overflow-hidden rounded-3xl border p-3 text-left transition-all"
                                    :class="booking.design_type === d.label ? 'border-black bg-black text-white' : 'border-black/15 bg-white hover:border-black/40'"
                                    @click="booking.design_type = d.label"
                                >
                                    <p class="text-base font-semibold">{{ d.label }}</p>
                                    <p class="font-jp mt-1 text-[11px] opacity-70">{{ d.jp }}</p>
                                    <div v-if="booking.design_type === d.label" class="absolute right-3 top-3 rounded-full bg-white/10 p-1">
                                        <CheckIcon class="h-4 w-4" />
                                    </div>
                                </button>
                            </div>

                            <textarea
                                v-model="booking.design_description"
                                rows="3"
                                class="w-full rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm"
                                placeholder="Комментарий к дизайну (цвет, нюансы, примеры)"
                            />

                            <label class="block rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm">
                                <span class="text-black/70">Референсы (до 5 фото)</span>
                                <input
                                    class="mt-2 block w-full text-sm"
                                    type="file"
                                    accept="image/*"
                                    multiple
                                    @change="(e) => (booking.design_photos = Array.from(e.target.files || []).slice(0, 5))"
                                />
                                <p v-if="booking.design_photos?.length" class="mt-2 text-xs text-black/60">
                                    Выбрано: {{ booking.design_photos.length }}
                                </p>
                            </label>
                        </div>

                        <div v-else-if="step === 4" class="space-y-3">
                            <input v-model="booking.contact_name" placeholder="Имя" class="w-full rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm" />
                            <input v-model="booking.contact_phone" placeholder="Телефон" inputmode="tel" class="w-full rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm" />
                            <input v-model="booking.contact_telegram" placeholder="@username (необязательно)" class="w-full rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm" />
                            <textarea v-model="booking.comment" rows="2" placeholder="Комментарий (необязательно)"
                                class="w-full rounded-3xl border border-black/15 bg-white px-3 py-3 text-sm" />
                        </div>

                        <div v-else class="space-y-3 text-sm">
                            <div class="rounded-3xl border border-black/10 bg-white p-4">
                                <p class="text-xs tracking-[0.25em] text-black/60">ПРОСМОТР</p>
                                <p class="mt-2 text-lg font-semibold">Проверьте заявку</p>
                                <div class="mt-3 space-y-1 text-black/80">
                                    <p><strong>Дата:</strong> {{ booking.date }} {{ booking.slot }}</p>
                                    <p><strong>Форма:</strong> {{ booking.nail_shape }}</p>
                                    <p><strong>Дизайн:</strong> {{ booking.design_type }}</p>
                                    <p><strong>Контакт:</strong> {{ booking.contact_name }} · {{ booking.contact_phone }}</p>
                                </div>
                                <p v-if="booking.comment" class="mt-3 text-xs text-black/60">{{ booking.comment }}</p>
                            </div>
                            <p v-if="errorText" class="rounded-2xl border border-black/10 bg-[#f3bec755] px-3 py-3 text-sm">
                                {{ errorText }}
                            </p>
                        </div>
                    </div>

                    <div class="relative mt-5 flex gap-2">
                        <button
                            class="inline-flex items-center justify-center gap-2 rounded-2xl border border-black/15 bg-white px-4 py-3 text-sm transition-all disabled:opacity-40"
                            :disabled="step === 1"
                            @click="step -= 1"
                        >
                            <ChevronLeftIcon class="h-4 w-4" />
                            Назад
                        </button>
                        <button
                            v-if="step < 5"
                            class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-black px-4 py-3 text-sm text-white transition-all disabled:opacity-40"
                            :disabled="!canNext"
                            @click="step += 1"
                        >
                            Далее
                            <ChevronRightIcon class="h-4 w-4" />
                        </button>
                        <button
                            v-else
                            class="inline-flex flex-1 items-center justify-center rounded-2xl bg-black px-4 py-3 text-sm text-white transition-all disabled:opacity-40"
                            :disabled="loading || !canNext"
                            @click="submitBooking"
                        >
                            {{ loading ? 'Отправляем…' : 'Подтвердить' }}
                        </button>
                    </div>
                </div>
            </section>

            <section v-if="activeTab === 'portfolio'" class="lapki-panel space-y-3">
                <div v-for="item in portfolio" :key="item.id" class="rounded-3xl border border-black/10 bg-white p-3">
                    <img v-if="item.images?.length" :src="`/storage/${item.images[0]}`" class="h-44 w-full rounded-xl object-cover" />
                    <p class="mt-2 text-lg font-medium">{{ item.title }}</p>
                    <p class="text-sm text-black/70">{{ item.caption }}</p>
                </div>
                <p v-if="portfolio.length === 0" class="text-sm text-black/50">Портфолио пока пустое.</p>
            </section>

            <section v-if="activeTab === 'my-bookings'" class="lapki-panel space-y-3">
                <div v-for="item in myBookings" :key="item.id" class="rounded-3xl border border-black/10 bg-white p-3 text-sm">
                    <div class="flex items-center justify-between">
                        <p class="font-medium">{{ item.start_at }}</p>
                        <span class="rounded-full bg-black/5 px-2 py-1 text-xs">{{ item.status }}</span>
                    </div>
                    <p class="mt-1">{{ item.design_type }} · {{ item.nail_shape }}</p>
                </div>
                <p v-if="myBookings.length === 0" class="text-sm text-black/50">У вас пока нет записей.</p>
            </section>
        </main>

        <footer class="sticky bottom-0 border-t border-black/10 bg-white/95 px-4 py-3">
            <div class="grid grid-cols-4 gap-2 text-xs text-black/70">
                <div class="flex items-center gap-1"><CheckBadgeIcon class="h-4 w-4" /> status</div>
                <div class="flex items-center gap-1"><PhotoIcon class="h-4 w-4" /> portfolio</div>
                <div class="flex items-center gap-1"><UserCircleIcon class="h-4 w-4" /> profile</div>
                <div class="text-right font-jp">いらっしゃいませ</div>
            </div>
        </footer>
    </div>
</template>
