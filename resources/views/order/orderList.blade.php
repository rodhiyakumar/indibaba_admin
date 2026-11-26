@extends('layout/master')
@section('content')
    <div class="content-wrapper">
        <div class="container-full">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="d-flex align-items-center">
                    <div class="mr-auto">
                        <h3 class="page-title">{{ $title }}</h3>
                        <div class="d-inline-block align-items-center">
                            <nav>
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href={{ url('dashboard') }}><i class="mdi mdi-home-outline"></i></a></li>
                                    <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="box">
                            <div class="box-header with-boder">
                                <h4 class="">List</h4>
                            </div>
                            <div class="box-body">
                                <ul class="nav nav-tabs mb-3" id="paymentStatusTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="all-tab" data-toggle="tab" href="#" role="tab" onclick="filterByPaymentStatus('all')">All</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="paid-tab" data-toggle="tab" href="#" role="tab" onclick="filterByPaymentStatus('Paid')">Paid</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="pending-tab" data-toggle="tab" href="#" role="tab" onclick="filterByPaymentStatus('Pending')">Pending/UnPaid</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="failed-tab" data-toggle="tab" href="#" role="tab" onclick="filterByPaymentStatus('Failed')">Failed</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="cancelled-tab" data-toggle="tab" href="#" role="tab" onclick="filterByPaymentStatus('Timeout')">Timeout</a>
                                    </li>
                                </ul>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0" id="dataTable">

                                        <thead>
                                            <tr>
                                                <th scope="col">Action</th>
                                                <th scope="col">Order Id</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Order Status</th>
                                                <th scope="col">Is Paid</th>
                                                <th scope="col">Order Amount</th>
                                                <th scope="col">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection


@section('scripts')
    <script>
        const orderDetailUrl = "{{ route('order.detail', ['id' => ':id']) }}";
        let currentPaymentStatus = 'all';
        $(document).ready(function() {
            getAllOrders();
        })

        function filterByPaymentStatus(status) {
            currentPaymentStatus = status;
            $('.nav-link').removeClass('active');
            if (status === 'all') {
                $('#all-tab').addClass('active');
            } else if (status === 'Paid') {
                $('#paid-tab').addClass('active');
            } else if (status === 'Pending') {
                $('#pending-tab').addClass('active');
            } else if (status === 'Failed') {
                $('#failed-tab').addClass('active');
            } else if (status === 'Timeout') {
                $('#timeout-tab').addClass('active');
            }
            getAllOrders();
        }

        // Delete Category
        function deleteProduct(id) {
            const chk = confirm('Are you sure you want to delete this item?');
            var deleteUrl = "{{ route('product.delete', ['id' => ':id']) }}";
            deleteUrl = deleteUrl.replace(':id', id);
            if (chk === true) {
                $.ajax({
                    url: deleteUrl,
                    type: 'delete',
                    dataType: 'json',
                    data: {
                        '_token': "{{ csrf_token() }}",
                        id
                    },
                    beforeSend: function() {
                        $("body").addClass("loading");
                    },
                    success: function(result) {
                        if (result.status) {
                            $.toast({
                                heading: 'Success',
                                text: result.message,
                                icon: 'success',
                                hideAfter: 5000,
                                position: 'top-right',
                            });
                            getAllProducts();
                        } else {
                            $.toast({
                                heading: 'Error',
                                text: result.message,
                                icon: 'error',
                                hideAfter: 5000,
                                position: 'top-right',
                            });
                        }
                    },
                    complete: function() {
                        $("body").removeClass("loading");
                    },
                });
            }
        }

        // Get All Category
        function getAllOrders() {
            $("#dataTable").dataTable().fnDestroy();
            $('#dataTable').DataTable({
                bSort: false,
                searching: true,
                // dom: "Bfrtip",
                bLengthChange: false,
                pageLength: 10,
                ajax: function(data, callback, settings) {
                    let page = data.start;
                    // console.log(data)
                    page = Math.ceil((page - 1) / 10) + 1;
                    let url = `{{ route('admin.order.fetch', ['page' => 'PAGE']) }}`.replace('PAGE', page) + '?search=' + data.search.value;
                    if (currentPaymentStatus !== 'all') {
                        url += '&paymentStatus=' + currentPaymentStatus;
                    }
                    $.ajax({
                        url: url,
                        // dataType: 'text',
                        type: 'get',
                        // data: {
                        //     RecordsStart: data.start,
                        //     PageSize: data.length
                        // },
                        success: function(data, textStatus, jQxhr) {
                            // callback({
                            //     // draw: data.draw,
                            //     data: [],
                            //     recordsTotal: 0,
                            //     recordsFiltered: 0
                            // });
                            callback({
                                // draw: data.draw,
                                data: data.data,
                                recordsTotal: data.totalRecords,
                                recordsFiltered: data.totalRecords
                            });
                        },
                        error: function(jqXhr, textStatus, errorThrown) {}
                    });
                },
                serverSide: true,
                aoColumns: [{
                        mData: null,
                        "bSortable": false,
                        "mRender": function(d) {
                            let btn = '';
                            const detailUrl = orderDetailUrl.replace(':id', d.id);
                            btn +=
                                `<a href='${detailUrl}' class='btn btn-xs btn-info '><i class="fa fa-eye"></i></a>`;
                            return btn;
                        }
                    },
                    {
                        mData: 'id'
                    },
                    {
                        mData: 'name'
                    },
                    {
                        mData: 'orderStatus'
                    }, {
                        mData: null,
                        "bSortable": false,
                        "mRender": function(d) {
                            return d.isPaid ? 'Yes' : 'No';
                        }
                    },
                    {
                        mData: 'totalAmount'
                    },
                    // {
                    //     mData: 'couponName'
                    // },
                    {
                        mData: null,
                        "sWidth": "200px",
                        "mRender": function(d) {
                            let date =
                                `<b>Created At</b> ${date_time_format(d.createdAt,'MMM, DD YYYY')}<br/>`;
                            date += `<b>Updated At</b> ${date_time_format(d.updatedAt,'MMM, DD YYYY')}`;
                            return date;
                        }
                    }
                ]
            });
        }
    </script>
@endsection
