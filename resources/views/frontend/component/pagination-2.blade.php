@if ($model->hasPages())
    <div class="sixdo-pagination-container" style="display: flex; align-items: center; justify-content: center; gap: 15px; margin-top: 30px; font-family: 'Roboto', sans-serif;">
        
        {{-- Previous Page Link (Hidden on Page 1 as shown in sample) --}}
        @php
            $currentPage = $model->currentPage();
            $lastPage = $model->lastPage();
        @endphp

        {{-- Page Numbers --}}
        @foreach ($model->getUrlRange(max(1, $currentPage - 2), min($lastPage, $currentPage + 2)) as $page => $url)
            @php
                // Build a clean SEO friendly pagination URL
                $cleanUrl = str_replace('.html', '', $url);
                $paginationUrl = str_replace('?page=', '/trang-', $cleanUrl).config('apps.general.suffix');
                $paginationUrl = ($page == 1) ? str_replace('/trang-1', '', $paginationUrl) : $paginationUrl;
            @endphp
            
            @if ($page == $currentPage)
                <span class="page-num active" style="display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; background: #212121; color: #fff; font-weight: bold; font-size: 14px;">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginationUrl }}" class="page-num" style="display: inline-flex; align-items: center; justify-content: center; width: 35px; height: 35px; color: #212121; font-size: 14px; text-decoration: none; transition: background 0.2s;">
                    {{ $page }}
                </a>
            @endif
        @endforeach

        {{-- Next Page indicator » --}}
        @if ($model->hasMorePages())
            @php
                $nextPageUrl = str_replace('.html', '', $model->nextPageUrl());
                $nextPageUrl = str_replace('?page=', '/trang-', $nextPageUrl).config('apps.general.suffix');
            @endphp
            <a href="{{ $nextPageUrl }}" style="color: #212121; font-size: 18px; text-decoration: none; margin: 0 5px;">
                &raquo;
            </a>
            
            {{-- Last Page link --}}
            @php
                $lastPageUrl = str_replace('.html', '', $model->url($lastPage));
                $lastPageUrl = str_replace('?page=', '/trang-', $lastPageUrl).config('apps.general.suffix');
            @endphp
            <a href="{{ $lastPageUrl }}" style="color: #212121; font-size: 14px; text-decoration: none; margin-left: 5px;">
                Trang cuối
            </a>
        @endif
    </div>
@endif
