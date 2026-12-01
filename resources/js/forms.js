import { prepareForm, validateForm, focusError } from './validation';
import { api } from './api';

export function clientForm(deleteEndpoint = null, request = api) {
    return {
        busy: false,
        errors: {},
        deleted: false,
        message: '',

        submit(event) {
            if (this.busy) {
                event.preventDefault();
                return;
            }

            const form = event.target;

            this.errors = validateForm(form, prepareForm(form));

            if (Object.keys(this.errors).length) {
                event.preventDefault();
                focusError(form, this.errors);
                return;
            }

            this.busy = true;
        },

        async deletePost() {
            if (this.busy || this.deleted) return;

            this.errors = {};
            this.message = '';

            if (!deleteEndpoint) {
                this.errors = {
                    request: 'The delete endpoint is missing. Reload this page.',
                };
                return;
            }

            this.busy = true;

            try {
                const token = await this.$store.auth.getToken();

                // The API helper uses XHR and supplies the CSRF header.
                await request(deleteEndpoint, {
                    method: 'DELETE',
                    headers: {
                        Authorization: `Bearer ${token}`,
                    },
                });

                this.deleted = true;
                this.message = 'The post was deleted successfully.';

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