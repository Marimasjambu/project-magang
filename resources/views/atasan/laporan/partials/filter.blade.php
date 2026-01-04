<div class="d-flex align-items-center gap-2">
    <form method="GET" action="{{ url()->current() }}" class="d-flex align-items-center gap-2">
        <div>
            <input type="month" id="monthFilter" name="month" class="form-control form-control-sm"
                value="{{ request('month') ?? ($selectedMonthYear ?? '') }}"
                style="width: 140px; font-size: 0.8rem; border-radius: 8px;">
        </div>

        <div>
            <button type="submit" id="filterBtn" class="btn btn-sm btn-success"
                style="font-size: 0.8rem; padding: 0.3rem 0.6rem; border-radius: 8px;">
                <i class="fas fa-calendar me-1"></i>Filter
            </button>
        </div>

        <div>
            @if (request('month') || (isset($selectedMonthYear) && $selectedMonthYear))
                <a href="{{ url()->current() }}" id="resetBtn" class="btn btn-sm btn-warning"
                    style="font-size: 0.8rem; padding: 0.3rem 0.6rem; border-radius: 8px;">
                    <i class="fas fa-undo me-1"></i>Reset
                </a>
            @else
                <button type="button" id="resetBtn" class="btn btn-sm btn-secondary" disabled
                    style="font-size: 0.8rem; padding: 0.3rem 0.6rem; border-radius: 8px;">
                    <i class="fas fa-undo me-1"></i>Reset
                </button>
            @endif
        </div>
    </form>

</div>
