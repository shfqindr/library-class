<?php
// ============================================
// FILE: resources/views/emails/submission-responded.blade.php
// ============================================
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { 
            background: {{ $status === 'approved' ? '#10b981' : '#ef4444' }}; 
            color: white; 
            padding: 20px; 
            text-align: center; 
        }
        .content { background: #f9fafb; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .info { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid {{ $status === 'approved' ? '#10b981' : '#ef4444' }}; }
        .footer { text-align: center; color: #6b7280; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>
                @if($status === 'approved')
                    ✅ Pengajuan Disetujui
                @else
                    ❌ Pengajuan Ditolak
                @endif
            </h1>
        </div>
        
        <div class="content">
            <p>Halo,</p>
            <p>Pengajuan jadwal Library Class Anda telah ditinjau oleh Admin Perpustakaan.</p>
            
            <div class="info">
                <strong>Status:</strong> {{ $status === 'approved' ? 'Disetujui' : 'Ditolak' }}<br>
                <strong>Tanggal Acara:</strong> {{ $eventDate }}<br>
                <strong>Ditinjau pada:</strong> {{ $respondedAt }}
            </div>
            
            <div class="info">
                <strong>Balasan Admin:</strong><br>
                {{ $adminResponse }}
            </div>
            
            @if($status === 'approved')
                <p>Silahkan persiapkan acara sesuai jadwal yang telah disetujui.</p>
            @else
                <p>Anda dapat mengajukan kembali dengan perbaikan yang diperlukan.</p>
            @endif
        </div>
        
        <div class="footer">
            <p>Email otomatis dari Library Class System</p>
        </div>
    </div>
</body>
</html>