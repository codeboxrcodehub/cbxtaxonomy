<?php

namespace CbxTaxonomyScoped\Illuminate\Contracts\Validation;

use CbxTaxonomyScoped\Illuminate\Validation\Validator;
interface ValidatorAwareRule
{
    /**
     * Set the current validator.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return $this
     */
    public function setValidator(Validator $validator);
}
