<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: system-ui, sans-serif; line-height: 1.5; color: #1e293b;">
<p>Hello {{ $candidateName }},</p>
<p>This is a reminder that your assessment for <strong>{{ $matrixTitle }}</strong> is scheduled soon.</p>
<p>
    <strong>Time:</strong> {{ $startsAt }} – {{ $endsAt }}<br>
    <strong>Expert:</strong> {{ $expertName }}
</p>
<p style="font-size: 12px; color: #64748b;">You received this because you booked a slot on SkillUp.</p>
</body>
</html>
