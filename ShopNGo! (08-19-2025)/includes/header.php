<div class="main-header-container">
        <div class="logo-section">
            <div class="logo-placeholder"><img src="images/logo.png"></img></div>
            <div class="website-name">SHOPNGO</div>
        </div>

    <div class="search-bar-container">
        <input type="text" class="search-input-box" placeholder="Search for products" id="searchBox">
        <button class="search-button" onclick="doSearch()">
            <div class="search-icon">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjMDAwIiBkPSJNMTUuNSAxNGgtLjc5bC0uMjgtLjI3QTYuNDcgNi40NyAwIDAgMCAxNiA5LjVBNi41IDYuNSAwIDEgMCA5LjUgMTZjMS42MSAwIDMuMDktLjU5IDQuMjMtMS41N2wuMjcuMjh2Ljc5bDUgNC45OUwyMC40OSAxOXptLTYgMEM3LjAxIDE0IDUgMTEuOTkgNSA5LjVTNy4wMSA1IDkuNSA1UzE0IDcuMDEgMTQgOS41UzExLjk5IDE0IDkuNSAxNCIvPjwvc3ZnPg==">
            </div>
        </button>
    </div>

    <div class="right-side-icons">
        <button class="header-icon-button location-btn" onclick="showLocation()">
            <div class="icons">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZTE4MjNmIiBkPSJNMTIgMkM4LjEzIDIgNSA1LjEzIDUgOWMwIDUuMjUgNyAxMyA3IDEzczctNy43NSA3LTEzYzAtMy44Ny0zLjEzLTctNy03bTAgOS41YTIuNSAyLjUgMCAwIDEgMC01YTIuNSAyLjUgMCAwIDEgMCA1Ii8+PC9zdmc+">
            </div>
        </button>
        <button class="header-icon-button checklist-btn" onclick="openChecklist()">
            <div class="icons">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZTE4MjNmIiBkPSJNMjEuNSAwaC0xOUEyLjUgMi41IDAgMCAwIDAgMi41djE5QTIuNSAyLjUgMCAwIDAgMi41IDI0aDE5YTIuNSAyLjUgMCAwIDAgMi41LTIuNXYtMTlBMi41IDIuNSAwIDAgMCAyMS41IDBtLTMgOS41SDE0YTEgMSAwIDAgMSAwLTJoNC41YTEgMSAwIDAgMSAwIDJtMSA4YTEgMSAwIDAgMS0xIDFIMTRhMSAxIDAgMCAxIDAtMmg0LjVhMSAxIDAgMCAxIDEgMU0xMS4zIDUuNmwtMyA0YTEgMSAwIDAgMS0uNzMuNGExIDEgMCAwIDEtLjc4LS4yOWwtMS41LTEuNWExIDEgMCAxIDEgMS40Mi0xLjQybC42OC42OUw5LjcgNC40YTEgMSAwIDAgMSAxLjYgMS4ybTAgMTBsLTMgNGExIDEgMCAwIDEtMS41MS4xMWwtMS41LTEuNWExIDEgMCAwIDEgMS40Mi0xLjQybC42OC42OUw5LjcgMTQuNGExIDEgMCAwIDEgMS42IDEuMiIvPjwvc3ZnPg==">
            </div>
        </button>
        <button class="header-icon-button shopping-bag-btn" onclick="openCart()">
            <div class="icons">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZTE4MjNmIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik04LjQxOCAzLjI1Yy4yOC0uNTkuODg0LTEgMS41ODItMWg0Yy42OTggMCAxLjMwMS40MSAxLjU4MiAxYy42ODMuMDA2IDEuMjE2LjAzNyAxLjY5Mi4yMjNhMy4yNSAzLjI1IDAgMCAxIDEuNDI2IDEuMDljLjM2Ny40OTQuNTQgMS4xMjcuNzc2IDEuOTk4bC43NDIgMi43MjJsLjI4Ljg0MWwuMDI0LjAzYy45MDEgMS4xNTQuNDcyIDIuODctLjM4NiA2LjMwMWMtLjU0NiAyLjE4My0uODE4IDMuMjc0LTEuNjMyIDMuOTFjLS44MTQuNjM1LTEuOTM5LjYzNS00LjE4OS42MzVoLTQuNjNjLTIuMjUgMC0zLjM3NSAwLTQuMTg5LS42MzVjLS44MTQtLjYzNi0xLjA4Ny0xLjcyNy0xLjYzMi0zLjkxYy0uODU4LTMuNDMxLTEuMjg3LTUuMTQ3LS4zODYtNi4zMDFsLjAyNC0uMDNsLjI4LS44NDFsLjc0Mi0yLjcyMmMuMjM3LS44NzEuNDEtMS41MDUuNzc2LTEuOTk5YTMuMjUgMy4yNSAwIDAgMSAxLjQyNi0xLjA4OWMuNDc2LS4xODYgMS4wMDgtLjIxNyAxLjY5Mi0uMjIybS4wMDIgMS41MDJjLS42NjIuMDA3LS45MjguMDMyLTEuMTQ4LjExOGExLjc1IDEuNzUgMCAwIDAtLjc2OC41ODdjLS4xNzYuMjM3LS4yOC41NjgtLjU3IDEuNjM1bC0uNTcgMi4wODlDNi4zODQgOSA3Ljc3OCA5IDkuNjg0IDloNC42MzFjMS45MDcgMCAzLjMgMCA0LjMyLjE4bC0uNTY5LTIuMDg5Yy0uMjktMS4wNjctLjM5NC0xLjM5OC0uNTctMS42MzVhMS43NSAxLjc1IDAgMCAwLS43NjgtLjU4N2MtLjIyLS4wODYtLjQ4Ni0uMTExLTEuMTQ4LS4xMThBMS43NSAxLjc1IDAgMCAxIDE0IDUuNzVoLTRhMS43NSAxLjc1IDAgMCAxLTEuNTgtLjk5OCIgY2xpcC1ydWxlPSJldmVub2RkIi8+PC9zdmc+">
            </div>
        </button>
        <button class="header-icon-button user-profile-btn" onclick="openProfile()">
            <div class="icons">
                <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBmaWxsPSIjZTE4MjNmIiBkPSJNMTIgMTJjMi4yMSAwIDQtMS43OSA0LTRzLTEuNzktNC00LTRzLTQgMS43OS00IDRzMS43OSA0IDQgNG0wIDJjLTIuNjcgMC04IDEuMzQtOCA0djJoMTZ2LTJjMC0yLjY2LTUuMzMtNC04LTQiLz48L3N2Zz4=">
            </div>
        </button>
    </div>
</div>

<?php include 'includes/navigation.php'; ?>
