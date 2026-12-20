<div class="form-grid">
    <div class="field">
        <label class="field__label" for="field-userId">Author</label>
        <select
            id="field-userId"
            name="userId"
            class="field__input"
            data-field-input="userId"
            aria-describedby="field-hint-userId field-error-userId"
        >
            <option value="">Select author</option>
        </select>
        <p class="field__hint" id="field-hint-userId" data-author-hint>Required. Only active users are listed.</p>
        <p class="field__error" id="field-error-userId" data-field-error="userId" hidden></p>
    </div>

    <div class="field">
        <label class="field__label" for="field-categoryId">Category</label>
        <select
            id="field-categoryId"
            name="categoryId"
            class="field__input"
            data-field-input="categoryId"
            aria-describedby="field-hint-categoryId field-error-categoryId"
        >
            <option value="">No category</option>
        </select>
        <p class="field__hint" id="field-hint-categoryId">Optional. A blog has at most one category.</p>
        <p class="field__error" id="field-error-categoryId" data-field-error="categoryId" hidden></p>
    </div>

    <div class="field field--full">
        <x-ui.form-field
            name="title"
            label="Title"
            maxlength="255"
            placeholder="Eloquent relationships"
            hint="Required. Up to 255 characters."
        />
    </div>

    <div class="field field--full">
        <x-ui.form-field
            name="description"
            label="Description"
            maxlength="255"
            placeholder="Paliwanag ng hasMany at belongsTo gamit ang User at Blog."
            hint="Optional. Up to 255 characters; shown on the blog card."
            :required="false"
        />
    </div>

    <div class="field field--full">
        <span class="field__label" id="blog-tags-label">Tags</span>
        <div class="tag-options" role="group" aria-labelledby="blog-tags-label" data-tag-options></div>
        <p class="field__hint">Choose any number of tags. The selection is replaced every time you save.</p>
        <p class="field__error" data-field-error="tagIds" hidden></p>
    </div>

    <div class="field field--full">
        <label class="field__label" for="blog-body-editor">Body</label>
        <div class="editor-shell" data-editor-shell>
            <div id="blog-editor-toolbar" class="editor-toolbar ql-toolbar ql-snow" role="toolbar" aria-label="Editor toolbar">
                <span class="ql-formats">
                    <button type="button" class="ql-bold" title="Bold" aria-label="Bold"><i data-lucide="bold" aria-hidden="true"></i></button>
                    <button type="button" class="ql-italic" title="Italic" aria-label="Italic"><i data-lucide="italic" aria-hidden="true"></i></button>
                    <button type="button" class="ql-strike" title="Strikethrough" aria-label="Strikethrough"><i data-lucide="strikethrough" aria-hidden="true"></i></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-link" title="Link" aria-label="Link"><i data-lucide="link" aria-hidden="true"></i></button>
                    <button type="button" class="ql-header" value="2" title="Heading" aria-label="Heading"><i data-lucide="heading-2" aria-hidden="true"></i></button>
                    <button type="button" class="ql-blockquote" title="Quote" aria-label="Quote"><i data-lucide="quote" aria-hidden="true"></i></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-list" value="bullet" title="Bullet list" aria-label="Bullet list"><i data-lucide="list" aria-hidden="true"></i></button>
                    <button type="button" class="ql-list" value="ordered" title="Numbered list" aria-label="Numbered list"><i data-lucide="list-ordered" aria-hidden="true"></i></button>
                </span>
                <span class="ql-formats">
                    <button type="button" class="ql-undo" title="Undo" aria-label="Undo"><i data-lucide="undo-2" aria-hidden="true"></i></button>
                    <button type="button" class="ql-redo" title="Redo" aria-label="Redo"><i data-lucide="redo-2" aria-hidden="true"></i></button>
                </span>
            </div>
            <div id="blog-body-editor" data-editor></div>
        </div>
        <p class="field__error" data-field-error="body" hidden></p>
    </div>
</div>
