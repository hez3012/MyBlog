<dialog
    class="confirm-dialog"
    data-confirm-dialog
    aria-labelledby="confirm-dialog-title"
    aria-describedby="confirm-dialog-message"
>
    <form method="dialog" class="confirm-dialog__panel">
        <h2 class="confirm-dialog__title" id="confirm-dialog-title" data-confirm-title>Delete item?</h2>
        <p class="confirm-dialog__message" id="confirm-dialog-message" data-confirm-message>
            This item will be moved to Trash and can be restored later.
        </p>

        <div class="confirm-dialog__actions">
            <button type="button" class="button button--ghost" data-confirm-cancel>Cancel</button>
            <button type="button" class="button button--danger" data-confirm-accept>Delete</button>
        </div>
    </form>
</dialog>
