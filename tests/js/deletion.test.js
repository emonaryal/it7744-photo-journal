import { expect, it, vi } from 'vitest';
import { clientForm } from '../../resources/js/forms';
import { ApiError } from '../../resources/js/api';

function setup(request) {
    const state = clientForm('/api/posts/12', request);

    state.$store = {
        auth: {
            getToken: vi.fn().mockResolvedValue('12|credential'),
            invalidate: vi.fn().mockResolvedValue(),
        },
    };

    state.$dispatch = vi.fn();

    return state;
}

it('deletes through the API with a bearer credential and refreshes images', async () => {
    const request = vi.fn().mockResolvedValue({ message: 'Deleted' });
    const state = setup(request);

    await state.deletePost();

    expect(request).toHaveBeenCalledWith('/api/posts/12', {
        method: 'DELETE',
        headers: { Authorization: 'Bearer 12|credential' },
    });

    expect(state.deleted).toBe(true);
    expect(state.busy).toBe(false);
    expect(state.message).toContain('deleted successfully');
    expect(state.$dispatch).toHaveBeenCalledWith('photo-published');

    await state.deletePost();

    expect(request).toHaveBeenCalledTimes(1);
});

it('blocks a second deletion while the first request is pending', async () => {
    let finish;

    const request = vi.fn(() => new Promise(resolve => {
        finish = resolve;
    }));

    const state = setup(request);
    const pending = state.deletePost();

    await vi.waitFor(() => expect(request).toHaveBeenCalledOnce());
    await state.deletePost();

    expect(request).toHaveBeenCalledOnce();
    expect(state.busy).toBe(true);

    finish({ message: 'Deleted' });
    await pending;

    expect(state.deleted).toBe(true);
});

it('keeps the confirmation available after a network failure and permits retry', async () => {
    const failure = new ApiError('Connection failed', 0);

    const request = vi.fn()
        .mockRejectedValueOnce(failure)
        .mockResolvedValueOnce({ message: 'Deleted' });

    const state = setup(request);

    await state.deletePost();

    expect(state.deleted).toBe(false);
    expect(state.busy).toBe(false);
    expect(state.errors.request).toBe('Connection failed');
    expect(state.$dispatch).not.toHaveBeenCalled();

    await state.deletePost();

    expect(state.deleted).toBe(true);
    expect(state.errors).toEqual({});
});

it('shows server validation feedback without claiming deletion succeeded', async () => {
    const failure = new ApiError('Invalid request', 422, {
        post: ['This post cannot be deleted.'],
    });

    const state = setup(vi.fn().mockRejectedValue(failure));

    await state.deletePost();

    expect(state.errors.post).toBe('This post cannot be deleted.');
    expect(state.deleted).toBe(false);
    expect(state.message).toBe('');
    expect(state.$store.auth.invalidate).toHaveBeenCalledWith(failure);
});

it('does not send a deletion when the login credential cannot be obtained', async () => {
    const request = vi.fn();
    const state = setup(request);
    const failure = new ApiError('Log in again.', 401);

    state.$store.auth.getToken.mockRejectedValue(failure);

    await state.deletePost();

    expect(request).not.toHaveBeenCalled();
    expect(state.errors.request).toBe('Log in again.');
    expect(state.deleted).toBe(false);
    expect(state.busy).toBe(false);
    expect(state.$store.auth.invalidate).toHaveBeenCalledWith(failure);
});

it('refuses deletion when a standard form has no delete endpoint', async () => {
    const request = vi.fn();
    const state = clientForm(null, request);

    await state.deletePost();

    expect(request).not.toHaveBeenCalled();
    expect(state.errors.request).toContain('endpoint is missing');
    expect(state.deleted).toBe(false);
});