import { api } from './api';
import { prepareForm, validateForm, focusError } from './validation';

export function publisher(request = api) {
    return {
        busy: false,
        errors: {},
        message: '',
        preview: '',

        choose(file) {
            if (this.preview) {
                URL.revokeObjectURL(this.preview);
            }

            this.preview = file ? URL.createObjectURL(file) : '';
        },

        destroy() {
            if (this.preview) {
                URL.revokeObjectURL(this.preview);
            }
        },

        async publish(form) {
            if (this.busy) return;

            const data = prepareForm(form);

            this.errors = validateForm(form, data);
            this.message = '';

            if (Object.keys(this.errors).length) {
                focusError(form, this.errors);
                return;
            }

            this.busy = true;

            try {
                const token = await this.$store.auth.getToken();

                await request('/api/posts', {
                    method: 'POST',
                    data,
                    headers: {
                        Authorization: `Bearer ${token}`,
                    },
                });

                form.reset();

                form.elements.namedItem('submission_key').value =
                    crypto.randomUUID();

                this.choose(null);

                this.message =
                    'Your photo was published. My Images has been refreshed.';

                this.$dispatch('photo-published');
            } catch (error) {
                this.errors = Object.keys(error.errors || {}).length
                    ? error.errors
                    : { request: error.message };

                await this.$store.auth.invalidate(error);
            } finally {
                this.busy = false;
            }
        },
    };
}