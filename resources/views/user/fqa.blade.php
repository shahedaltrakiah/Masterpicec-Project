@extends('layouts.userNavigation')

@section('content')

    <section class="tstbite-components" style="margin-top: -20px;">
        <h5 class="py-3 mb-3 mb-lg-5 h4 border-bottom border-gray-200">Frequently Asked Questions (FAQ)</h5>

        <div class="faq-container">
            <div class="faq-item">
                <div class="question">How do I adjust serving sizes for your recipes?</div>
                <div class="answer">All our recipes include a serving size calculator. Simply click the number of servings you'd like, and the ingredient quantities will automatically adjust while maintaining the perfect proportions.</div>
            </div>

            <div class="faq-item">
                <div class="question">Can I substitute ingredients in your recipes?</div>
                <div class="answer">Yes! Under each recipe, you'll find a section called "Common Substitutions" that lists tested alternatives for various dietary needs and preferences. If you don't see the substitution you're looking for, feel free to leave a comment!</div>
            </div>

            <div class="faq-item">
                <div class="question">Why do you recommend specific cooking temperatures?</div>
                <div class="answer">Cooking temperatures are crucial for food safety and achieving the best results. Our temperatures have been tested to ensure food cooks evenly and reaches safe internal temperatures while maintaining optimal texture and flavor.</div>
            </div>

            <div class="faq-item">
                <div class="question">How can I save my favorite recipes?</div>
                <div class="answer">Create a free account to save unlimited recipes to your personal cookbook, organize them into collections, and add your own notes. You can also share your collections with friends and family!</div>
            </div>

            <div class="faq-item">
                <div class="question">Are your recipes tested?</div>
                <div class="answer">Absolutely! Each recipe goes through multiple test rounds in different home kitchens before being published. We test with various equipment types to ensure consistent results regardless of your setup.</div>
            </div>

            <div class="faq-item">
                <div class="question">Can I print your recipes?</div>
                <div class="answer">Yes! Look for the printer icon next to each recipe. Our print version removes ads and unnecessary images while maintaining all crucial information in an easy-to-read format.</div>
            </div>
        </div>

    </section>

@endsection
