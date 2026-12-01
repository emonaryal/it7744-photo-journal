import { api, ApiError } from './api';

export function authState(initialUser = null, request = api) {
    return {
        user: initialUser,
        token: null,
        ready: false,
        error: '',

        async init() {
            await this.refresh();
        },

        async refresh() {
            try {
                const result = await request('/api/session');

                if (this.user?.id !== result.user?.id) {
                    this.token = null;
                }

                this.user = result.user;
                this.error = '';
            } catch {
                this.error =
                    'Login status could not be checked. Refresh before making changes.';
            } finally {
                this.ready = true;
            }
        },

        async invalidate(error) {
            if ([401, 419].includes(error.status)) {
                this.token = null;
                await this.refresh();

                if (this.error) return;

                this.error = error.status === 419
                    ? 'Your session changed. Reload this page before making changes.'
                    : this.user
                        ? 'Your photo credential expired. Try again to obtain a new one.'
                        : 'Your session expired. Log in again.';
            }
        },

        async getToken() {
            if (!this.user) {
                throw new ApiError('Log in to publish or manage photos.', 401);
            }

            if (!this.token) {
                this.token = (
                    await request('/api/token', { method: 'POST' })
                ).token;
            }

            return this.token;
        },
    };
}