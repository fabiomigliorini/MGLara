<?php

    use MGLara\Models\ProdutoEmbalagem;

?>

<div class="form-group">
    <label for="variacao" class="col-sm-2 control-label">{!! Form::label('Variaçao:') !!}</label>
    <div class="col-sm-2">{!! Form::text('variacao', null, ['class'=> 'form-control', 'id'=>'variacao']) !!}
    </div>
</div>
<div class="form-group">
    <label for="referencia" class="col-sm-2 control-label">{!! Form::label('Referencia:') !!}</label>
    <div class="col-sm-2">{!! Form::text('referencia', null, ['class'=> 'form-control', 'id'=>'referencia']) !!}
    </div>
</div>
<div class="form-group">
    <label for="codprodutoimagem" class="col-sm-2 control-label">{!! Form::label('Imagem Principal:') !!}</label>
    <div class="col-sm-6">
          <label>
            <input type="radio" name="codprodutoimagem" id="optionsRadiosNull" value="" <?php echo empty($model->codprodutoimagem)?'checked':'' ?>>
            <img src="<?php echo URL::asset('public/imagens/semimagem.jpg') ?>" style="max-width:130px" class="img-thumbnail">
          </label>
          @foreach ($model->Produto->ProdutoImagemS()->orderBy('ordem')->get() as $pi)
              <label>
                <input type="radio" name="codprodutoimagem" id="optionsRadios{{$pi->codprodutoimagem}}" value="{{$pi->codprodutoimagem}}" <?php echo ($model->codprodutoimagem == $pi->codprodutoimagem)?'checked':'' ?>>
                <img src="<?php echo URL::asset('public/imagens/'.$pi->Imagem->observacoes);?>" id="{{$pi->Imagem->codimagem}}" style='max-width: 130px;' class="img-thumbnail">
              </label>
          @endforeach
    </div>
</div>
<div class="form-group">
    <label for="codprodutoimagemadicional" class="col-sm-2 control-label">{!! Form::label('Imagens Adicionais:') !!}</label>
    <div class="col-sm-6">
          <?php
            $codprodutoimagemadicionals = $model->ProdutoImagemProdutoVariacaoS()->select('codprodutoimagem')->get()->pluck('codprodutoimagem')->values()->toArray();
            // dd($codprodutoimagemadicionals);
          ?>
          @foreach ($model->Produto->ProdutoImagemS()->orderBy('ordem')->get() as $pi)
              <label>
                <input type="checkbox" name="codprodutoimagemadicional[{{$pi->codprodutoimagem}}]" id="optionsCheckbox{{$pi->codprodutoimagem}}" value="{{$pi->codprodutoimagem}}" <?php echo in_array($pi->codprodutoimagem, $codprodutoimagemadicionals)?'checked':'' ?>>
                <img src="<?php echo URL::asset('public/imagens/'.$pi->Imagem->observacoes);?>" id="{{$pi->Imagem->codimagem}}" style='max-width: 130px;' class="img-thumbnail">
              </label>
          @endforeach
    </div>
</div>

<div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
        {!! Form::submit($submitTextButton, array('class' => 'btn btn-primary')) !!}
    </div>
</div>

@section('inscript')
<script type="text/javascript">
$(document).ready(function() {
    $("#variacao").Setcase();

    $('#form-produto-variacao').on("submit", function(e) {
        var currentForm = this;
        e.preventDefault();
        bootbox.confirm("Tem certeza que deseja salvar?", function(result) {
            if (result) {
                currentForm.submit();
            }
        });
    });
});
</script>
@endsection
