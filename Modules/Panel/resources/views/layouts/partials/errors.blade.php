@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            <div class="flex items-center p-3.5 mb-4 rounded text-danger bg-danger-light dark:bg-danger-dark-light">
                <span class="ltr:pr-2 rtl:pl-2 ">
                    <strong class="ltr:mr-1 rtl:ml-1">خطا!</strong>
                    @foreach($errors->all() as $error)
                        <li class="pt-1">{{$error}}</li>
                    @endforeach
                </span>
            </div>
        </ul>
    </div>
@endif
