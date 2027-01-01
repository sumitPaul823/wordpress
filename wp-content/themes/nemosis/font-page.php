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


<?php get_footer();?>