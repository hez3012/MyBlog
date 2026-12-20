<div class="form-grid">
    <x-ui.form-field
        name="name"
        label="Name"
        maxlength="255"
        placeholder="Maria Santos"
        hint="Up to 255 characters."
    />

    <x-ui.form-field
        name="email"
        label="Email"
        type="email"
        maxlength="255"
        placeholder="maria@example.com"
        hint="Must be unique. A deleted user's email stays reserved."
    />

    <div class="field field--full">
        <label class="field__label" for="field-statusId">Status</label>
        <select
            id="field-statusId"
            name="statusId"
            class="field__input"
            data-field-input="statusId"
            aria-describedby="field-hint-statusId field-error-statusId"
        >
            <option value="">No status</option>
        </select>
        <p class="field__hint" id="field-hint-statusId">Optional. Choose “No status” when none applies.</p>
        <p class="field__error" id="field-error-statusId" data-field-error="statusId" hidden></p>
    </div>
</div>
