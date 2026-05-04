  <!--Main Slider-->
  <section class="main-slider">
      <div class="rev_slider_wrapper fullwidthbanner-container" id="rev_slider_two_wrapper" data-source="gallery">
          <div class="rev_slider fullwidthabanner" id="rev_slider_two" data-version="5.4.1">
              <ul>
                  @foreach ($sliderList as $slider)
                      <li data-description="Slide Description" data-easein="default" data-easeout="default"
                          data-masterspeed="1500" data-transition="parallaxvertical"
                          data-thumb="{{ asset($slider->slider) }}">

                          <img alt="" class="rev-slidebg" data-bgfit="cover" data-bgparallax="10"
                              data-bgposition="center center" data-bgrepeat="no-repeat"
                              src="{{ asset($slider->slider) }}">

                          {{-- Title --}}
                          @if ($slider->title)
                              <div class="tp-caption" data-x="['left']" data-y="['middle']" data-hoffset="['15']"
                                  data-voffset="['-50']"
                                  data-frames='[{"from":"y:[-100%]","speed":1500,"to":"o:1;","delay":1000}]'>
                                  <h2>{{ $slider->title }}</h2>
                              </div>
                          @endif

                          {{-- Description --}}
                          @if ($slider->description)
                              <div class="tp-caption" data-x="['left']" data-y="['middle']" data-hoffset="['15']"
                                  data-voffset="['70']"
                                  data-frames='[{"from":"y:[100%]","speed":1500,"to":"o:1;","delay":1000}]'>
                                  <div class="text">
                                      {{ $slider->description }}
                                  </div>
                              </div>
                          @endif

                          {{-- Buttons --}}
                          <div class="tp-caption tp-resizeme" data-x="['left']" data-y="['middle']"
                              data-hoffset="['15']" data-voffset="['160']"
                              data-frames='[{"from":"y:[100%]","speed":1500,"to":"o:1;","delay":1000}]'>
                              <div class="btns-box">

                                  {{-- Button 1 --}}
                                  @if ($slider->button_text)
                                      <a href="{{ $slider->button_link ?? '#' }}" target="{{ $slider->url_type }}"
                                          class="theme-btn btn-style-one">
                                          {{ $slider->button_text }}
                                      </a>
                                  @endif

                                  {{-- Button 2 --}}
                                  @if ($slider->button_text2)
                                      <a href="{{ $slider->button_link2 ?? '#' }}" target="{{ $slider->url_type }}"
                                          class="theme-btn btn-style-two">
                                          {{ $slider->button_text2 }}
                                      </a>
                                  @endif

                              </div>
                          </div>

                      </li>
                  @endforeach


              </ul>
          </div>
      </div>
  </section>
  <!--End Main Slider-->
