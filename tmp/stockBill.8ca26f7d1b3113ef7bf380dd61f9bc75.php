<?php if(!class_exists('raintpl')){exit;}?>
    <style type="text/css">
        .receipt-wrapper {
            width: 100%;
            padding: 10px;
            max-width: 20cm;
        }

        /* Заголовок документа */
        .doc-header {
            text-align: center;
            padding: 10px;
        }

        .doc-title {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 2em;
        }

        .doc-subtitle {
            margin-top: 2px;
            font-size: 1.5em;
        }

        .bill-card {
            border: 1px solid #000;
            page-break-inside: avoid;
            text-align: left;
        }

        .bill-row-top {
            display: flex;
            border-top: 1px solid #000;
            background-color: lightskyblue;
        }
        .bill-row-bottom {
            display: flex;
            
        }






        .bill-row-top > div {
            padding: 3px 4px;
        }

        .bill-status { width: 25%; text-transform: uppercase; background-color: #000; color:#fff }
        .bill-num    { width: 25%; }
        .bill-date   { width: 25%; }
        .bill-count  { width: 25%; text-align: right; }


        .bill-row-bottom > div {
            padding: 3px 4px;
            word-break: break-word;
        }

        .bill-client  { width: 50%; font-weight: bold; }
        .bill-comment { width: 50%; font-style: italic; }

        .items-section {
            margin-top: 20px;
        }

        .item-card {
            border-bottom: 1px solid #000;
            break-inside: avoid;
            margin-top: 2px;
        }
        .item-card-header > div > div {
            padding: 2px 3px;
        }

        .row-name {
            width:100%;
        }
        .item-name {
            text-align: left;
            word-break: break-word;
            font-size: 1.2em;
        }

        .col-qty {
            font-weight: bold;
            font-size: 1.5em;
            text-align: right;
        }

        .col-check {
            border: 2px solid #000;
            display: inline-block;
            text-align: center;
            padding: 2px;
            font-weight: bold;
            min-width: 20px;
            height: 20px;
        }

        .row-sector-header {
            display: flex;
            color: #000;
            text-align: left;
            

        }
        .item-card-header > div {
            font-weight: bold;
            padding: 2px 3px;
            border-bottom:#000 solid 1px;
        }

        .row-code {
            width:100%;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            color: #000;
            text-align: left;
        }

        .row-sector {
            width:100%;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            color: #000;
            text-align: left;
            padding-bottom: 5px;
        }


        .col-counter{
            display: inline-block;
        }
        .col-code   {
            font-size:1.5em;
            font-weight: bold;
        }

        .doc-footer {
            margin-top: 10px;
            padding-top: 5px;
            display: flex;
            justify-content: space-between;
        }

        @media (min-width: 15cm){/** A4*/
            .bill-card {
                border: 1px #000 solid;
            }
            .bill-row-top {
                border-top: none;
                width: 100%;
                background-color: cornsilk;
            }
            .bill-row-bottom {
                border: none;
                width: 100%;
                background-color: cornsilk;
            }


            .item-card-header{
                border: 1px #000 solid;
            }
            .item-card-header > div{
                border: none;
            }
            .item-card-header .row-name,.item-card-header .row-sector{
                background-color: lightskyblue;
                
                border-bottom:1px #000 solid;
            }
            .item-card{
                margin-bottom: 0px;
                border-bottom: 1px solid #000;
            }
            .item-card .col-sector{
                font-size:0.8em;
            }
            .row-sector{
                width: auto;
                background-color: #fff;
            }




            .item-name {
                text-align: left;
                word-break: break-word;
                flex: 1;
            }

            .col-qty {
                font-weight: bold;
                font-size: 1.5em;
                white-space: nowrap;
            }
            @page{
                size: A4 portrait;
                margin:0;
            }
        }
        @media (max-width: 80mm){/** 80mm*/
            .receipt-wrapper {
                min-width: 100% !important;
            }
            .item-name{
                font-size: 1.2em;
            }
            /* .bill-card{
                border-bottom: 1px dashed #000;
            } */
            .col-check {
                border: 1px solid #000;
                display: inline-block;
                min-width: 10px;
                height: 10px;
            }
            html, body, .receipt-wrapper {
                font-size: 7px;
                width: 100% !important;
                margin:0;
                padding: 0;
                min-width: 0 !important;
                box-sizing: border-box !important;
            }
            @page{
                size: 80mm 297mm portrait !important;
                margin:0;
            }
        }
                    @page{
                size: 80mm 297mm portrait !important;
                margin:0;
            }
    </style>

<div class="page receipt-wrapper">

    <div class="doc-header">
        <div class="doc-title"><?php echo $v->head->title;?></div>
        <div class="doc-subtitle">Складская накладная от <?php echo $v->head->date;?> г.</div>
    </div>

    <?php $counter1=-1; if( isset($v->bills) && is_array($v->bills) && sizeof($v->bills) ) foreach( $v->bills as $key1 => $value1 ){ $counter1++; ?>
    <div class="bill-card">
        <div class="bill-row-top">
            <?php if( isset($value1->commited_status) && $value1->commited_status ){ ?>
                <div class="bill-status"><?php echo $value1->commited_status;?></div>
            <?php }else{ ?>
                <div class="bill-num">-</div>
            <?php } ?>
            <div class="bill-num">№ <?php echo $value1->doc_num;?></div>
            <div class="bill-date"><?php echo $value1->doc_date_dot;?></div>
            <div class="bill-count"><?php echo $value1->doc_entry_count;?> поз.</div>
        </div>
        <div class="bill-row-bottom">
            <div class="bill-client">Клиент: <?php echo $value1->pcomp_label;?></div>
            <div class="bill-comment"><?php echo $value1->doc_comment;?></div>
        </div>

        <?php if( $value1->doc_type==2 ){ ?>
            <div class="bill-row-bottom">
                <div class="bill-status" style="width: 100%; text-align: center;">ПРИХОДАЯ НАКЛАДНАЯ</div>
            </div>
        <?php } ?>
    </div>
    <?php } ?>

    <div class="items-section">
        <div class="item-card-header">
            <div class="row-sector">
                <div class="col-sector" title="Сектор">
                    <span class="lbl">Сектор</span>
                </div>
                <div class="col-order" title="Заказ №">
                    <span class="lbl">Заказ №</span>
                </div>
                <div title="Остаток">
                    <span class="lbl">Остаток</span>
                </div>
            </div>
            <div class="row-code">
                <div>Код</div>
                <div>Единица</div>
                <div class="col-qty">Кол.</div>
                <div style="text-align: right;">✓</div>
            </div>
            <div>
                <div class="item-name">Название</div>
            </div>
        </div>
        <?php $counter1=-1; if( isset($v->rows) && is_array($v->rows) && sizeof($v->rows) ) foreach( $v->rows as $key1 => $value1 ){ $counter1++; ?>
        <div class="item-card">
            <div class="row-sector">
                <div class="col-sector" title="Сектор">
                    <?php echo $value1->product_sector;?>
                </div>
                <div class="col-order" title="Заказ №">
                    <?php echo $value1->doc_num;?>
                </div>
                <div style="text-align: right;">
                    <?php echo $value1->product_leftover;?>
                </div>
            </div>
            <div class="row-code">
                <div title="Код" class="col-code">
                    <?php echo $counter1+1;?>.  <?php echo $value1->product_code;?>
                </div>
                <div style="padding: 5px;">
                    <?php echo $value1->product_unit;?>
                </div>
                <div class="col-qty">
                    <?php echo $value1->product_quantity;?>
                </div>
                <div style="text-align: right;">
                    <div class="col-check"></div>
                </div>
            </div>
            <div class="row-name">
                <div class="item-name"> <?php echo $value1->product_name;?></div>
            </div>
        </div>
        <?php } ?>
    </div>
    <div class="doc-footer">
        <div>Выписал: <strong><?php echo $v->head->issuer;?></strong></div>
    </div>
</div>
