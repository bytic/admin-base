<?php

function translator()
{
    return new class () {
        public function trans($id)
        {
            return $id;
        }
    };
}
