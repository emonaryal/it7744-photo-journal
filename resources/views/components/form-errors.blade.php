<div
    class="error-list"
    role="alert"
    x-cloak
    x-show="Object.keys(errors).length"
>
    <ul class="list-disc pl-5">
        <template x-for="(message, field) in errors" :key="field">
            <li x-text="message"></li>
        </template>
    </ul>
</div>