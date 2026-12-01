import axios from 'axios';

export class ApiError extends Error {
    constructor(message, status = 0, errors = {}) {
        super(message);
        this.status = status;

        this.errors = Object.fromEntries(
            Object.entries(errors).map(([key, value]) => [
                key,
                Array.isArray(value) ? value[0] : String(value),
            ])
        );
    }
}

export function createApi(client = axios) {
    return async function request(url, options = {}) {
        try {
            const response = await client.request({
                ...options,
                url,
                adapter: 'xhr',
                withCredentials: true,
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    )?.content || '',
                    ...options.headers,
                },
            });

            return response.data;
        } catch (error) {
            throw new ApiError(
                error.response?.data?.message
                    || 'The request failed. Check your connection and try again.',
                error.response?.status || 0,
                error.response?.data?.errors || {}
            );
        }
    };
}

export const api = createApi();