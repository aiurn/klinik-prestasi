<p class="mb-4">Hello Team,</p>

<p class="mb-5">
    <strong>Congratulations! Your team has successfully received a mentor</strong> through
    Klinik Prestasi for the
    <strong>{{ $competitionName }} {{ $competitionYear }}</strong>,
    organized by <strong>{{ $organizingInstitution }}</strong>.
</p>

<h3 style="margin-bottom: 5px;">Your Assigned Mentor</h3>

<p style="margin-top: 0; margin-bottom: 32px;">
    <strong>Name:</strong> {{ $mentorName }}<br>
    <strong>Phone Number:</strong> {{ $mentorPhone }}<br>
    <strong>Email:</strong> {{ $mentorEmail }}
</p>

<h3 style="margin-bottom: 5px;">Mentoring Information</h3>

@if ($mentoringType === 'Work Review')
    <p style="margin-top: 0; margin-bottom: 5px;">
        Your mentoring request has been registered as a
        <strong>Work Review</strong> session.
        You can access your work through the following link:
    </p>

    <p style="margin-top: 0; margin-bottom: 32px;">
        <a href="{{ $workLink }}">{{ $workLink }}</a>
    </p>

@elseif ($mentoringType === 'Brainstorming')
    <p style="margin-top: 0; margin-bottom: 5px;">
        Your mentoring request has been registered as a
        <strong>Brainstorming</strong> session.
        During this session, you will have the opportunity to discuss
        and develop ideas with your assigned mentor based on the following topics:
    </p>

    <p style="margin-top: 0; margin-bottom: 32px;">
        <strong>Topics:</strong><br>
        {!! nl2br(e($topics)) !!}
    </p>
@endif

<h3 style="margin-bottom: 5px;">Your Team Information</h3>

<p style="margin-top: 0; margin-bottom: 5px;">
    Your team consists of the following members:
</p>

<ol style="margin-top: 0; margin-bottom: 32px;">
    @foreach ($teamMembers as $member)
        <li><strong>{{ $member['name'] }}</strong> – {{ $member['nim'] }}</li>
    @endforeach
</ol>

<p style="margin-top: 0; margin-bottom: 16px;">
    Your team is participating in the
    <strong>{{ $competitionName }} {{ $competitionYear }}</strong>,
    organized by {{ $organizingInstitution }}, in the
    <strong>{{ $cluster }}</strong> cluster.
    You are currently preparing for the
    <strong>{{ $competitionStage }}</strong> stage,
    with a submission deadline of <strong>{{ \Carbon\Carbon::parse($deadline)->format('F j, Y') }}</strong>.
</p>

<p style="margin-top: 0; margin-bottom: 16px;">
    <strong>Please coordinate with your assigned mentor to arrange further mentoring
    sessions and discuss your team's preparation.</strong>
</p>

<p style="margin-top: 0; margin-bottom: 32px;">
    Please note that you can still submit additional mentoring requests
    until <strong>{{ \Carbon\Carbon::parse($scheduleClose)->format('F j, Y') }}</strong>, while the mentoring request
    submission period remains open. We wish your team the best of luck in the competition!
</p>

<p style="margin-top: 0; margin-bottom: 0;">
    Best Regards,<br>
    <strong>Klinik Prestasi FORCES IPB</strong><br>
    {{ $cabinetName }}
</p>
