<?php
// Add these two imports at the top of app/Models/User.php:
use Illuminate\Database\Eloquent\Relations\HasMany;

// ...and these two methods inside the User class:
public function notes(): HasMany
{
    return $this->hasMany(Note::class);
}

public function categories(): HasMany
{
    return $this->hasMany(Category::class);
}
