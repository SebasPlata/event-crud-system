<?php

namespace App\Http\Controllers\Api;

use App\Models\Event;
use App\Http\Resources\EventResource;
use App\Http\Requests\EventStoreRequest;
use App\Http\Requests\EventUpdateRequest;
use Harryes\CrudPackage\Http\Controllers\CrudBaseController;

class EventController extends CrudBaseController
{
    /**
     * Constructor to bind the model and resource class to the BaseController.
     */
    public function __construct()
    {
        parent::__construct(
            Event::class,
            EventResource::class,
            EventStoreRequest::class,
            EventUpdateRequest::class
        );
    }
}