<?php get_header();?>
<button type="button" commandfor="confirm-delete" command="show-modal">
  Delete
</button>

<dialog id="confirm-delete" aria-labelledby="confirm-title">
  <h2 id="confirm-title">Delete this item?</h2>
  <p>This can't be undone.</p>

  <form method="post" action="/items/123/delete">
    <button type="button" commandfor="confirm-delete" command="close" autofocus>
      Cancel
    </button>
    <button type="submit" class="danger">Yes, delete</button>
  </form>
</dialog>

<style>
  dialog {
    border: 0;
    border-radius: 12px;
    padding: 1.5rem;
    width: min(90vw, 360px);
    box-shadow: 0 10px 40px rgb(0 0 0 / .25);
  }
  dialog::backdrop { background: rgb(0 0 0 / .5); }
  dialog h2 { margin: 0 0 .5rem; font-size: 1.25rem; }
  dialog form { display: flex; justify-content: flex-end; gap: .5rem; }
  button { padding: .5rem 1rem; cursor: pointer; }
  .danger { background: #c62828; color: #fff; border: 0; border-radius: 4px; }
</style>
<?php get_footer();?>