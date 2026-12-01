// ============================================
// FILE: resources/views/emails/submission-created.blade.php
// ============================================
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #2563eb; color: white; padding: 20px; text-align: center; }
        .content { background: #f9fafb; padding: 20px; margin: 20px 0; border-radius: 8px; }
        .info { background: white; padding: 15px; margin: 10px 0; border-left: 4px solid #2563eb; }
        .footer { text-align: center; color: #6b7280; font-size: 12px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Pengajuan Baru Library Class</h1>
        </div>
        
        <div class="content">
            <p>Halo Admin Perpustakaan,</p>
            <p>Ada pengajuan jadwal Library Class baru yang perlu ditinjau:</p>
            
            <div class="info">
                <strong>Fakultas:</strong> {{ $facultyName }}<br>
                <strong>Tanggal Acara:</strong> {{ $eventDate }}<br>
                <strong>Diajukan oleh:</strong> {{ $submittedBy }}
            </div>
            
            <div class="info">
                <strong>Keterangan:</strong><br>
                {{ $description }}
            </div>
            
            <p>Silahkan login ke sistem untuk memberikan persetujuan atau penolakan.</p>
        </div>
        
        <div class="footer">
            <p>Email otomatis dari Library Class System</p>
        </div>
    </div>
</body>
</html>