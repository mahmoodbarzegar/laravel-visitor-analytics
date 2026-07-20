<?php

namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['user_id', 'ip_address', 'user_agent', 'url', 'method','device','platform','browser'];
}
