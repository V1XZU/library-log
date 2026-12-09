# Testing checklist

Tick these off while testing in the browser.

- [ ] `php artisan migrate:fresh --seed` runs without errors
- [ ] Can add, edit, view, and delete a book
- [ ] Duplicate ISBN shows an error
- [ ] Cannot delete a book with unreturned borrowings
- [ ] Borrowing a book reduces its copies by 1
- [ ] Cannot borrow a book with 0 copies
- [ ] Due date in the past shows an error
- [ ] Returning a book increases its copies by 1
- [ ] Cannot return the same borrowing twice
- [ ] Overdue records are highlighted
- [ ] Filters show the correct records
- [ ] Book detail page shows its borrowing history
- [ ] Success messages appear after every action

