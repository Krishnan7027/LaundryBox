<div wire:poll.keep-alive></div>

<script>
    livewire.on('notify', (customer) => {
        function handlePermission(permission) {
            notificationBtn.style.display = "shown";
                Notification.permission === 'granted' ? 'none' : 'block';
        }

        if (!("Notification" in window)) {
            alert("This browser does not support desktop notification");
        } else if (Notification.permission === "granted") {
            var notification = new Notification('Customer added successfully', {
                    icon: 'assets/img/xfortech.png',
                    body: "New customer:"+customer.name+" is added.",
                });
                notification.onclick = function() {
                    window.open("{{ url('customer') }}");
                };
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then((permission) => {
            if (permission === "granted") {
                var notification = new Notification('Customer added successfully', {
                    icon: 'assets/img/xfortech.png',
                    body: "New customer:"+customer.name+" is added.",
                });
                notification.onclick = function() {
                    window.open("{{ url('customer') }}");
                };
            }
            });
        }

    });
</script>
