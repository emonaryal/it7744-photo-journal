import { prepareForm, validateForm, focusError } from './validation';

export function clientForm() {
    return {
        busy: false,
        errors: {},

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
    };
}