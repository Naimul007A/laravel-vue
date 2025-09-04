<?php
namespace App\Services;

use App\Models\Profile;
use App\Services\Base\BaseService;

class ProfileService extends BaseService {
    /**
     * Create a new class instance.
     */
    public function __construct() {
        parent::__construct(new Profile(), ['name', 'profile_path']);
    }
}
