@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')

@section('sidebar')
    <a href="{{ route('perpus.dashboard') }}"
       class="block px-4 py-2 hover:bg-green-50 rounded-lg">
        Dashboard
    </a>

    <a href="{{ route('perpus.students.index') }}"
       class="block px-4 py-2 hover:bg-green-50 rounded-lg">
        Data Mahasiswa
    </a>

    <a href="{{ route('perpus.students.import.form') }}"
       class="block px-4 py-2 hover:bg-green-50 rounded-lg">
        Upload Pendaftar
    </a>

       <a href="{{ route('perpus.complaints.index') }}"
       class="block px-4 py-2 hover:bg-green-50 rounded-lg">
        Aduan Mahasiswa
    </a>

    <a href="{{ route('perpus.certificates.index') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Edit Sertifikat
</a>
    
     <a href="{{ route('perpus.users.index') }}"
       class="block px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 font-medium">
        Registrasi Akun
    </a>
   

    <a href="{{ route('perpus.reports.index') }}"
       class="block px-4 py-2 hover:bg-green-50 rounded-lg">
        Laporan Bulanan
    </a>
@endsection

<div class="bg-white rounded-xl shadow-sm border border-slate-200">

    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-semibold text-slate-700">
            Daftar User Terdaftar
        </h2>
        <p class="text-sm text-slate-500">
            Approve atau tolak akun yang mendaftar.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Role</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
            @foreach($users as $user)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3 font-medium text-slate-700">
                        {{ $user->name }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ $user->email }}
                    </td>

                    <td class="px-5 py-3 text-slate-600">
                        {{ ucfirst($user->role) }}
                    </td>

                    <td class="px-5 py-3 text-center">
                        @if($user->status === 'pending')
                            <span class="px-3 py-1 text-xs font-medium bg-yellow-100 text-yellow-700 rounded-full">
                                Pending
                            </span>
                        @elseif($user->status === 'approved')
                            <span class="px-3 py-1 text-xs font-medium bg-emerald-100 text-emerald-700 rounded-full">
                                Approved
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs font-medium bg-red-100 text-red-600 rounded-full">
                                Rejected
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-3 text-center space-x-2">
                        @if($user->status === 'pending')
                            <form action="{{ route('perpus.users.approve',$user->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-emerald-600 text-white rounded-md hover:bg-emerald-700 transition">
                                    Approve
                                </button>
                            </form>

                            <form action="{{ route('perpus.users.reject',$user->id) }}" method="POST" class="inline">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                                    Reject
                                </button>
                            </form>
                        @else
                            <span class="text-slate-400 text-xs">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-4">
        {{ $users->links() }}
    </div>

</div>

@endsection