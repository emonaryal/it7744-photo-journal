import { api } from './api';
import { safeLocalUrl, filterClass } from './validation';

export function gallery(endpoint, privateGallery = false, request = api) {
    return {
        photos: [],
        page: 1,
        lastPage: 1,
        total: 0,
        loading: false,
        error: '',
        sequence: 0,
        safeLocalUrl,
        filterClass,

        async init() {
            await this.load(1);
        },

        async load(page = 1) {
            const sequence = ++this.sequence;

            this.loading = true;
            this.error = '';

            try {
                const headers = privateGallery
                    ? {
                        Authorization:
                            `Bearer ${await this.$store.auth.getToken()}`,
                    }
                    : {};

                const result = await request(endpoint, {
                    params: { page },
                    headers,
                });

                if (sequence !== this.sequence) return;

                this.photos = result.data;
                this.page = result.meta.current_page;
                this.lastPage = result.meta.last_page;
                this.total = result.meta.total;
            } catch (error) {
                if (sequence !== this.sequence) return;

                this.photos = [];
                this.error = error.message;

                await this.$store.auth.invalidate(error);
            } finally {
                if (sequence === this.sequence) {
                    this.loading = false;
                }
            }
        },
    };
}