@php
  $hasInstagram = (bool) old('has_instagram', $dealer->has_instagram);
  $hasYoutube = (bool) old('has_youtube', $dealer->has_youtube);
  $hasWebsite = (bool) old('has_website', $dealer->has_website);
  $hasLocation = (bool) old('has_location', $dealer->has_location);
@endphp

<x-admin.form-section title="Dealer details" />

<x-admin.form-row :cols="2">
  <div class="admin-field">
    <label for="name">Store name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $dealer->name) }}" required />
    @error('name')<p class="admin-error">{{ $message }}</p>@enderror
  </div>

  <div class="admin-field">
    <label for="district">District</label>
    <input id="district" type="text" name="district" value="{{ old('district', $dealer->district) }}" required />
    @error('district')<p class="admin-error">{{ $message }}</p>@enderror
  </div>
</x-admin.form-row>

<div class="admin-field">
  <label for="address">Address</label>
  <textarea id="address" name="address" rows="4" required>{{ old('address', $dealer->address) }}</textarea>
  @error('address')<p class="admin-error">{{ $message }}</p>@enderror
</div>

<x-admin.form-row :cols="2">
  <div class="admin-field">
    <label for="state">State / region</label>
    <select id="state" name="state" required>
      <option value="">Select state or region</option>
      @foreach ($states as $state)
        <option value="{{ $state }}" @selected(old('state', $dealer->state) === $state)>{{ $state }}</option>
      @endforeach
    </select>
    @error('state')<p class="admin-error">{{ $message }}</p>@enderror
  </div>

  <div class="admin-field">
    <label for="phone">Phone (optional)</label>
    <input id="phone" type="text" name="phone" value="{{ old('phone', $dealer->phone) }}" />
    @error('phone')<p class="admin-error">{{ $message }}</p>@enderror
  </div>
</x-admin.form-row>

<div class="admin-field">
  <label for="sort_order">Sort order</label>
  <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $dealer->sort_order) }}" />
  @error('sort_order')<p class="admin-error">{{ $message }}</p>@enderror
</div>

<x-admin.form-toggle
  name="is_active"
  label="Active"
  hint="When enabled, this dealer appears on the Find a store page."
  :checked="old('is_active', $dealer->is_active)"
/>

<x-admin.form-section title="Prime dealership">
  <label class="admin-checkbox admin-dealer-option">
    <input type="checkbox" name="is_prime" value="1" @checked(old('is_prime', $dealer->is_prime)) />
    <span>
      <strong>Prime Dealership</strong>
      <span class="admin-muted">Shows a Prime Dealership label on the store card and sorts this dealer first.</span>
    </span>
  </label>
</x-admin.form-section>

<x-admin.form-section title="Social media and links">
  <div class="admin-dealer-link-list">
    <div class="admin-dealer-link-block">
      <label class="admin-checkbox admin-dealer-option">
        <input
          type="checkbox"
          name="has_instagram"
          value="1"
          data-dealer-link-toggle="#dealer-instagram-field"
          @checked($hasInstagram)
        />
        <span>
          <strong>Instagram</strong>
          <span class="admin-muted">Shows the Instagram icon on the store card.</span>
        </span>
      </label>
      <div id="dealer-instagram-field" class="admin-field" @if (! $hasInstagram) hidden @endif>
        <label for="instagram_url">Instagram link</label>
        <input
          id="instagram_url"
          type="url"
          name="instagram_url"
          value="{{ old('instagram_url', $dealer->instagram_url) }}"
          placeholder="https://www.instagram.com/handle"
          @class(['is-invalid' => $errors->has('instagram_url')])
        />
        @error('instagram_url')<p class="admin-error">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="admin-dealer-link-block">
      <label class="admin-checkbox admin-dealer-option">
        <input
          type="checkbox"
          name="has_youtube"
          value="1"
          data-dealer-link-toggle="#dealer-youtube-field"
          @checked($hasYoutube)
        />
        <span>
          <strong>YouTube</strong>
          <span class="admin-muted">Shows the YouTube icon on the store card.</span>
        </span>
      </label>
      <div id="dealer-youtube-field" class="admin-field" @if (! $hasYoutube) hidden @endif>
        <label for="youtube_url">YouTube link</label>
        <input
          id="youtube_url"
          type="url"
          name="youtube_url"
          value="{{ old('youtube_url', $dealer->youtube_url) }}"
          placeholder="https://www.youtube.com/@channel"
          @class(['is-invalid' => $errors->has('youtube_url')])
        />
        @error('youtube_url')<p class="admin-error">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="admin-dealer-link-block">
      <label class="admin-checkbox admin-dealer-option">
        <input
          type="checkbox"
          name="has_website"
          value="1"
          data-dealer-link-toggle="#dealer-website-field"
          @checked($hasWebsite)
        />
        <span>
          <strong>Website</strong>
          <span class="admin-muted">Shows the website icon on the store card.</span>
        </span>
      </label>
      <div id="dealer-website-field" class="admin-field" @if (! $hasWebsite) hidden @endif>
        <label for="website_url">Website link</label>
        <input
          id="website_url"
          type="url"
          name="website_url"
          value="{{ old('website_url', $dealer->website_url) }}"
          placeholder="https://www.example.com"
          @class(['is-invalid' => $errors->has('website_url')])
        />
        @error('website_url')<p class="admin-error">{{ $message }}</p>@enderror
      </div>
    </div>

    <div class="admin-dealer-link-block">
      <label class="admin-checkbox admin-dealer-option">
        <input
          type="checkbox"
          name="has_location"
          value="1"
          data-dealer-link-toggle="#dealer-location-field"
          @checked($hasLocation)
        />
        <span>
          <strong>Location</strong>
          <span class="admin-muted">Shows the map-pin icon. Tip: in Google Maps open the shop, tap Share, then Copy link.</span>
        </span>
      </label>
      <div id="dealer-location-field" class="admin-field" @if (! $hasLocation) hidden @endif>
        <label for="map_url">Google Maps link</label>
        <input
          id="map_url"
          type="url"
          name="map_url"
          value="{{ old('map_url', $dealer->map_url) }}"
          placeholder="https://maps.app.goo.gl/…"
          @class(['is-invalid' => $errors->has('map_url')])
        />
        @error('map_url')<p class="admin-error">{{ $message }}</p>@enderror
      </div>
    </div>
  </div>
</x-admin.form-section>
