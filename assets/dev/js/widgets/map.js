document.addEventListener('DOMContentLoaded', () => {
	// Handles popup visibility and positioning
	const handlePopupVisibility = (marker, popup, popupContent, mapContainer) => {
		const dataTitle = marker.dataset.title;
		const description = marker.dataset.description || 'No description';

		// Update popup content
		popupContent.innerHTML = `
    <h3 class="map-popup-title">${dataTitle}</h3>
    <div class="map-popup-description">${description}</div>
  `;

		// Position popup relative to the marker
		const rect = marker.getBoundingClientRect();
		const mapAreaRect = mapContainer.getBoundingClientRect();

		popup.style.left = `${rect.left - mapAreaRect.left}px`;
		popup.style.top = `${rect.top - mapAreaRect.top}px`;

		// Show popup
		popup.style.height = `${popupContent.offsetHeight}px`;
		popup.classList.add('visible');
		marker.classList.add('active'); // Add active class to the marker
	};

	// Hides the popup and removes active class from marker
	const hidePopup = (popup, activeMarker) => {
		popup.classList.remove('visible');
		popup.style.height = '0';
		if (activeMarker) {
			activeMarker.classList.remove('active'); // Remove active class
		}
	};

	// Gradually reveals markers with animation
	const revealMarkers = (markers) => {
		markers.forEach((marker, index) => {
			setTimeout(() => {
				marker.style.opacity = '1';
			}, index * 400); // 0.4-second delay between markers
		});
	};

	// Main code for .map-area
	document.querySelectorAll('.map-area').forEach((mapContainer) => {
		const mapElement = mapContainer.querySelector('.map');
		const popup = mapContainer.querySelector('.map-popup');
		const popupContent = mapContainer.querySelector('.map-popup-content');

		if (!mapElement || !popup || !popupContent) {
			console.warn('Map or popup elements missing in container:', mapContainer);
			return;
		}

		// Positions all markers
		const positionMarkers = () => {
			const markers = mapContainer.querySelectorAll('.marker-popup');
			markers.forEach((marker) => {
				const x = parseFloat(marker.dataset.x);
				const y = parseFloat(marker.dataset.y);

				if (!isNaN(x) && !isNaN(y)) {
					marker.style.left = `${x}%`;
					marker.style.top = `${y}%`;
				}
			});
			return markers;
		};

		// Initialize markers
		const markers = positionMarkers();
		revealMarkers(markers); // Trigger marker animation

		let activeMarker = null;

		// Events for internal markers
		mapElement.addEventListener('mouseover', (event) => {
			const marker = event.target.closest('.marker-popup');
			if (marker) {
				if (activeMarker && activeMarker !== marker) {
					activeMarker.classList.remove('active'); // Remove active class from the previous marker
				}
				activeMarker = marker;
				handlePopupVisibility(marker, popup, popupContent, mapContainer);
			}
		});

		mapElement.addEventListener('mouseleave', (event) => {
			const relatedTarget = event.relatedTarget;
			if (!relatedTarget || !popup.contains(relatedTarget)) {
				hidePopup(popup, activeMarker);
				activeMarker = null;
			}
		});
	});

	// Handles external markers
	document
		.querySelectorAll('.marker-popup:not(.map-area .marker-popup)')
		.forEach((externalMarker) => {
			const dataTitle = externalMarker.dataset.title;

			if (!dataTitle) return;

			externalMarker.addEventListener('mouseenter', () => {
				document.querySelectorAll('.map-area').forEach((mapContainer) => {
					const targetMarker = mapContainer.querySelector(
						`.marker-popup[data-title="${dataTitle}"]`,
					);
					const popup = mapContainer.querySelector('.map-popup');
					const popupContent = mapContainer.querySelector('.map-popup-content');

					if (targetMarker && popup && popupContent) {
						if (!targetMarker.classList.contains('active')) {
							targetMarker.classList.add('active'); // Add active class only when modal is shown
						}
						handlePopupVisibility(
							targetMarker,
							popup,
							popupContent,
							mapContainer,
						);
					}
				});
			});

			externalMarker.addEventListener('mouseleave', () => {
				document.querySelectorAll('.map-area').forEach((mapContainer) => {
					const popup = mapContainer.querySelector('.map-popup');
					const activeMarker = mapContainer.querySelector(
						'.marker-popup.active',
					);
					if (popup) hidePopup(popup, activeMarker);
				});
			});
		});
});
