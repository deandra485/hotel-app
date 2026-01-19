@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Livewire.on('swal:confirm', ({
            id
        }) => {
            Swal.fire({
                title: 'Are you sure?',
                text: "This hotel will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('delete', id)
                }
            })
        });

        Livewire.on('swal:deleted', () => {
            refresh();
            Swal.fire(
                'Deleted!',
                'Hotel has been deleted.',
                'success'
            )
        });
    </script>
@endpush

<div>
    <main id="main" class="main">

        <div class="pagetitle">
            <h1>Hotels</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item">Pages</li>
                    <li class="breadcrumb-item active">Blank</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" class='form-control' placeholder="Search ..."
                                        wire:model.live.debounce.300ms="search">
                                </div>
                                <div class="col-lg-6">
                                    <a href="{{ route('hotels.create') }}">
                                        <button class="btn btn-primary float-end">Create Hotel</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">

                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        {{-- <th scope="col">No</th> --}}
                                        <th scope="col">Name</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Check In Time</th>
                                        <th scope="col">Check Out Time</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($hotels as $hotel)
                                        <tr>
                                            {{-- <th scope="row">{{ $loop->iteration }}</th> --}}
                                            <td>{{ $hotel->name }}</td>
                                            <td>{{ $hotel->address }}</td>
                                            <td>{{ $hotel->phone }}</td>
                                            <td>{{ $hotel->email }}</td>
                                            <td>{{ $hotel->check_in_time }}</td>
                                            <td>{{ $hotel->check_out_time }}</td>
                                            <td class="d-flex gap-2">
                                                <a href="{{ route('hotels.edit', $hotel->id) }}"
                                                    class="btn btn-warning">Edit</a>
                                                <button wire:click="confirmDelete({{ $hotel->id }})"
                                                    class="btn btn-danger">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{ $hotels->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
</div>
