<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;
 
class Dompdf_gen {
    public function __construct() {
        // Set dompdf options
        $options = new Options();
        $options->set('isRemoteEnabled', true);

        // Initialize dompdf
        $dompdf = new Dompdf($options);
        $CI = &get_instance();
        $CI->dompdf = $dompdf;
    }
}
