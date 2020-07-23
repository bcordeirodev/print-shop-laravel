<div class="filter-export-container tiles w-100-p m-t-15 hide">
    <div class="tiles-body">
        <div class="row js-filters">
            <div class="col-12">
                <div class="row js-filter">
                    <div class="form-group col-md-3 js-col-filter">
                        <div class="controls w-100-p">
                            <div class="controls w-100-p">
                                <select name="campo[]" class="no-padding col-md-12 js-select-filter" data-controller="usuario">
                                    @foreach ($filterFields as $i => $filterField)
                                        @if(($filterField['show']))
                                            <option value='{{ $i }}'> {{ $filterField['label']}} </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-2 js-col-condition">
                        <div class="controls w-100-p">
                            <select name="condicao[]" class="no-padding w-100-p">
                                <option value="3" data-type="default">Contém</option>
                                <option value="4" data-type="default">Não contém</option>
                                <option value="1" data-type="default date money numeric boolean list">Igual a</option>
                                <option value="2" data-type="default date money numeric boolean list">Diferente de</option>
                                <option value="5" data-type="default">Começa com</option>
                                <option value="6" data-type="default">Termina com</option>
                                <option value="9" data-type="default date money numeric">Menor que</option>
                                <option value="10" data-type="default date money numeric">Menor ou igual que</option>
                                <option value="7" data-type="default date money numeric">Maior que</option>
                                <option value="8" data-type="default date money numeric">Maior ou igual que</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group col-md-5 js-col-value">
                        <div class="controls w-100-p">
                            <input type="text" name="valor[]" class="form-control w-100-p display-block" placeholder="Insira um valor">
                        </div>
                    </div>
                    <div class="form-group col-md-2 js-col-operator">
                        <div class="controls input-group w-100-p">
                            <select name="operador[]" class="no-padding">
                                <option value="1">E</option>
                                <option value="2">Ou</option>
                            </select>
                            <a href="javascript:;" class="btn btn-danger input-group-addon tip js-remove-filter hide" data-original-title="Remover este filtro"><i class="mdi mdi-minus mdi-white"></i></a>
                            <a href="javascript:;" class="btn btn-primary input-group-addon tip js-add-filter" data-original-title="Adicionar um novo filtro"><i class="mdi mdi-plus mdi-white"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tiles-footer padding-15">
        <div class="row">
            <div class="col-md-7">
                <div class="btn-group hide">
                    <a href="javascript:;" class="btn dropdown-toggle btn-default" data-toggle="dropdown" title="">Exportar resultados <span class="caret"></span></a>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                        <a href="javascript:;" class="dropdown-item js-export-table" data-type="excel">Excel</a>
                        <a href="javascript:;" class="dropdown-item js-export-table" data-type="csv">CSV</a>
                    </div>
                    <ul class="dropdown-menu hide">
                        <li>
                            <a href="javascript:;" class="js-export-table" data-type="excel">Excel</a>
                        </li>
                        <li>
                            <a href="javascript:;" class="js-export-table" data-type="csv">CSV</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-5 text-right">
                <a href="javascript:;" class="btn btn-cons btn-default js-reset-filters m-b-0" title="">Limpar</a>
                <a href="javascript:;" class="btn btn-cons btn-success js-filter-table m-b-0 m-r-0" title="">Filtrar</a>
            </div>
        </div>
    </div>
</div>