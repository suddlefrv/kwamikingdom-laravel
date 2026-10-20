<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        align-items: center;
        justify-content: center;
    }

    .toast {
        position: fixed;
        top: 25px;
        right: 30px;
        border-radius: 12px;
        background: #fff;
        padding: 20px 35px 20px 25px;
        box-shadow: 0 6px 20px -5px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transform: translateY(-12px);
        opacity: 0;
        pointer-events: none;
        transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.35);
    }

    .toast.is-visible {
        transform: translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    .toast .toast-content {
        display: flex;
        align-items: center;
    }

    .toast-content .check {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 35px;
        min-width: 35px;
        background-color: #950b0b;
        color: #fff;
        font-size: 20px;
        border-radius: 50%;
    }
    .suces{
        background-color: #6ac51b!important;
    }
    .toast-content .message {
        display: flex;
        flex-direction: column;
        margin: 0 20px;
    }

    .message .text {
        font-size: 16px;
        font-weight: 400;
        color: #666666;
    }

    .message .text.text-1 {
        font-weight: 600;
        color: #333;
    }

    .toast .close {
        position: absolute;
        top: 10px;
        right: 15px;
        padding: 5px;
        cursor: pointer;
        opacity: 0.7;
    }

    .toast .close:hover {
        opacity: 1;
    }

    .toast .progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;

    }
    .toast .progress-nediyon {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        width: 100%;

    }
    .toast .progress:before {
        content: "";
        position: absolute;
        bottom: 0;
        right: 0;
        height: 100%;
        width: 100%;
        background-color: #950b0b;
    }
    .toast .progress-nediyon:before{
        content: "";
        position: absolute;
        bottom: 0;
        right: 0;
        height: 100%;
        width: 100%;
        background-color: #6ac51b;
    }
    .progress.active:before {
        animation: progress 5s linear forwards;
    }
    .progress-nediyon.active:before {
        animation: progress 5s linear forwards;
    }
    @keyframes progress {
        100% {
            right: 100%;
        }
    }

    .toast.active ~ button {
        pointer-events: none;
    }

</style>
<div class="toast kk-auth-alert{{ $errors->has('discord') ? ' is-visible' : '' }}" id="error" role="alert" aria-live="polite">

    <div class="toast-content">
        <i class="fa-solid fa-x check"></i>

        <div class="message">
            <span class="text text-1">Error</span>
            <span class="text text-2" id="alertmsg">{{ $errors->first('discord') }}</span>
        </div>
    </div>
    <button type="button" class="close" data-dismiss aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <div class="progress"></div>
</div>
<div class="toast kk-auth-alert" id="success" role="status" aria-live="polite">

    <div class="toast-content">
        <i class="fa-solid fa-check check suces"></i>

        <div class="message">
            <span class="text text-1">Success</span>
            <span class="text text-2" id="successmsg"></span>
        </div>
    </div>
    <button type="button" class="close" data-dismiss aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <div class="progress-nediyon" id="sucu"></div>
</div>
