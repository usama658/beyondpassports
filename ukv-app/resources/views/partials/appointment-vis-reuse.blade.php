{{--
  The VIS fingerprint-reuse answer, shared by every appointment hub.

  The 59-month rule is EU Visa Code Art. 13 and is therefore identical everywhere, which is
  why it lives here instead of being pasted fifteen times. What is NOT identical is the only
  part applicants actually care about: whether reuse lets them avoid attending in person.
  That is the consulate's and its UK operator's policy, it genuinely differs, and getting it
  wrong costs someone a wasted journey or a missed deadline.

  So the universal rule and its limits are fixed below, and each page passes its own
  $consequence. There is no default on purpose: a page that has not had that question
  answered should not silently inherit another country's answer, which is exactly the
  mistake this partial exists to prevent.

  $consequence is author-written markup from the hub page, never user input, so it is
  echoed unescaped to allow <b> emphasis.
--}}
@php($__vis = trim($consequence ?? ''))
@if ($__vis === '')
    @php(throw new \InvalidArgumentException('appointment-vis-reuse: $consequence is required; each hub must state its own attendance rule.'))
@endif
<details><summary>I gave fingerprints for an earlier Schengen visa. Do I have to give them again?</summary><p>Probably not, and the clock is the part people get wrong. Fingerprints held in the Visa Information System can be reused for <b>59 months</b> from the day they were taken, under Article 13 of the EU Visa Code. That runs from the capture date: not from when your last visa was issued, not from when it expired, and not from your passport, so renewing your passport does not reset it. It also works across the Schengen Area, so prints given for one country's visa count towards another's. Keep a copy of the old visa sticker if you have one, as it helps tie your history together.</p><p>What it reliably saves you is the fingerprint scanner at the counter, and three limits apply wherever you are applying. It covers fingerprints only, so a current photo is still taken or submitted every time. The visa centre cannot search VIS before you submit, so nobody there can confirm in advance that your record will be found, which is why the previous capture date and visa number want filling in on the form rather than left blank. And the consulate can still take fresh prints inside the 59 months if your record cannot be retrieved, the stored quality is poor, or there is any doubt about identity, so leave some slack rather than booking travel tight against it. Reuse is allowed in principle rather than guaranteed in practice, which is the distinction the next part turns on.</p><p>Attending in person exists mainly so your biometrics can be captured, which is why reuse can sometimes remove the trip altogether. Whether it does is the mission's own default rather than anything in the Visa Code, and the UK centre only implements what the mission has decided, so this is the part that differs by country.</p><p>{!! $__vis !!}</p><p>Children under 12 are exempt from fingerprinting altogether, as is anyone physically unable to give them. Reused prints never reduce the rest of the file either: purpose of trip, funds, accommodation and proof of your UK status are all still needed in full.</p></details>
