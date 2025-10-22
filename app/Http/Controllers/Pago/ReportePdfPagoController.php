<?php

namespace App\Http\Controllers\Pago;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Codedge\Fpdf\Fpdf\Fpdf;
use Illuminate\Support\Facades\DB;

class ReportePdfPagoController extends Controller
{
    protected $fpdf;

    public function __construct()
    {
        $this->fpdf = new Fpdf;
    }

    public function index($idPago)
    {
        $dato = DB::table('vw_gen_pago')
        ->where('id_pago', '=', $idPago)
        ->first();

        $datoResidente = DB::table('cat_residente')
        ->where('id_usuario', '=', $dato->id_usuario)
        ->first();

        if(empty($datoResidente->telefono)){
            $telefono = "";
        }else{
            $telefono = $datoResidente->telefono;
        }


       


        $this->fpdf->SetFont('Arial', 'B', 25);
        $this->fpdf->AddPage("L", ['217', '150']);
        $this->fpdf->Cell(200, 10, "PAISAJES DE GUATEL 1", 0, 0, 'C');
        $this->fpdf->Ln();
        $this->fpdf->Ln();
        $this->fpdf->SetFont('Arial', 'B', 22);
        $this->fpdf->Cell(120, 10, "RECIBO # " . utf8_decode($dato->no_recibo), 0, 0, 'L');
        $this->fpdf->Cell(15, 10, "Q. ", 0, 0, 'L');
        $this->fpdf->Cell(60, 10, $dato->precio_formato, "B", 0, 'L');
        $this->fpdf->Ln();
        $this->fpdf->Ln();

        $this->fpdf->SetFont('Arial', 'B', 15);
        $this->fpdf->Cell(35, 10, "Fecha:", 0, 0, 'L');
        $this->fpdf->Cell(35, 10, $dato->fecha_pago, "B", 0, 'L');

        $this->fpdf->Ln();
        $this->fpdf->Cell(35, 10, "Nombre:", 0, 0, 'L');
        $this->fpdf->Cell(160, 10, utf8_decode($dato->usuario), "B", 0, 'L');
        $this->fpdf->Ln();
      
        $this->fpdf->Cell(35, 10, utf8_decode("Teléfono:"), 0, 0, 'L');
        $this->fpdf->Cell(160, 10, utf8_decode($telefono), "B", 0, 'L');
        $this->fpdf->Ln();
        $this->fpdf->Cell(35, 10, utf8_decode("Fecha Inicio:"), 0, 0, 'L');
        $this->fpdf->Cell(35, 10, utf8_decode($dato->fecha_inicio), "B", 0, 'L');
        $this->fpdf->Cell(35, 10, utf8_decode("Fecha Final:"), 0, 0, 'L');
        $this->fpdf->Cell(35, 10, utf8_decode($dato->fecha_final), "B", 0, 'L');
        $this->fpdf->Ln();
        $this->fpdf->Cell(35, 10, utf8_decode("Comentario:"), 0, 0, 'L');
        
        $this->fpdf->SetFont('Arial', 'B', 10);
        $this->fpdf->Cell(160, 10, utf8_decode($dato->comentario), "B", 0, 'L');
        $this->fpdf->SetFont('Arial', 'B', 15);
        $this->fpdf->Ln();
        $this->fpdf->Ln();

        $this->fpdf->Cell(200, 8, utf8_decode( "Administración"), 0, 0, 'C');
        $this->fpdf->Ln();
        $this->fpdf->Cell(66, 8, "", 0, 0, 'C');
        $this->fpdf->Cell(66, 8, utf8_decode( "Firma"), "T", 0, 'C');
        $this->fpdf->Cell(66, 8, "", 0, 0, 'C');

        //$this->fpdf->Output();
        $this->fpdf->Output("RECIBO No " . utf8_decode($dato->no_recibo) . ".pdf" , "D");
        //return response($this->fpdf->Output('S'))->withHeaders(['Content-Type' => 'application/pdf']);
      //  exit;
    }
}
