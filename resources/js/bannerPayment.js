export var bannerPayment = (config) => ({
    steps: ['banner', 'date', 'duration', 'images', 'campaign', 'payment'],
    step: 0,

    bannerGroups: config.bannerGroups || {},
    groupId: null,
    formats: [],
    files: {},

    payments: config.payments || [],
    methodId: 1,

    durationPresets: config.durationPresets || [
        { months: 1, discount: 0 },
        { months: 2, discount: 10 },
        { months: 3, discount: 20 },
    ],
    startsAt: '',
    durationMonths: 3,
    name: '',
    url: '',

    isSubmitting: false,

    setGroup(id) {
        if (!id || this.groupId === String(id)) return;

        this.groupId = String(id);
        this.step = 1;

        this.startsAt = this.availableDates[0].date;

        this.files = {};
    },

    get selectedGroup() {
        return this.bannerGroups[this.groupId] || null;
    },

    get price() {
        return Number(this.selectedGroup?.price || 0);
    },

    get formats() {
        return this.selectedGroup?.formats || [];
    },

    get availableDates() {
        return this.selectedGroup?.available_dates || [];
    },

    get discount() {
        return this.durationPresets.find(p => p.months === Number(this.durationMonths))?.discount || 0;
    },

    get basePrice() {
        return Math.ceil(this.price * this.durationMonths);
    },

    get finalPrice() {
        return Math.round(this.basePrice * (100 - this.discount) / 100);
    },

    get endsAt() {
        if (!this.startsAt || !this.durationMonths) return '';

        const date = new Date(`${this.startsAt}T00:00:00`);
        date.setDate(date.getDate() + this.durationMonths * 30);

        return this.toDateString(date);
    },

    toDateString(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    },

    formatDate(value) {
        if (!value) return '';

        return new Intl.DateTimeFormat('ru-RU', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
        }).format(new Date(`${value}T00:00:00`));
    },

    formatPrice(value) {
        return new Intl.NumberFormat('ru-RU', {
            style: 'currency',
            currency: 'RUB',
            maximumFractionDigits: 0,
        }).format(value);
    },

    setFile(event, formatId) {
        const file = event.target.files[0];

        if (!file) {
            delete this.files[formatId];
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            window.pushToastAlert('Размер изображения не должен превышать 5 МБ.', 'error');
            event.target.value = '';
            delete this.files[formatId];
            return;
        }

        this.files[formatId] = file;
    },

    canContinue() {
        if (this.step === 3) return this.formats.length > 0
            && this.formats.every(format => !!this.files[format.id]);
        else if (this.step === 4) return this.name.length && this.url.length;

        return true;
    },

    canSubmit() {
        return !!this.groupId
            && !!this.startsAt
            && Number.isInteger(Number(this.durationMonths))
            && this.formats.every(format => !!this.files[format.id])
            && this.payments.some(payment => payment.value === Number(this.methodId));
    },

    async submitForm(event) {
        if (!this.canSubmit() || this.isSubmitting) return;

        this.isSubmitting = true;
        const form = event.target;
        const formData = new FormData(form);

        try {
            const response = await window.axios.post(form.action, formData, {
                headers: {
                    'Accept': 'application/json',
                },
            });

            if (response.data?.redirect_url) window.location.href = response.data.redirect_url;
        } catch (error) {
            if (error.response?.status === 422 && error.response.data?.errors) {
                const messages = Object.values(error.response.data.errors).flat();
                messages.forEach(message => window.pushToastAlert(message, 'error'));
            } else window.pushToastAlert('An error occurred while submitting the form', 'error');
        } finally {
            this.isSubmitting = false;
        }
    },

    nextStep() {
        if (!this.canContinue()) return;

        this.step++;
    },
});