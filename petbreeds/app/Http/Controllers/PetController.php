<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PetController extends Controller
{

public function index(){

$items = [

[
'id'=>1,
'name'=>'German Shepherd',
'image'=>'german.jpg',
'origin'=>'Germany',
'lifespan'=>'9-13 years',
'size'=>'Large',
'description'=>'The German Shepherd is one of the most intelligent and versatile dog breeds in the world. They are commonly used in police work, military service, search and rescue operations, and as service dogs. German Shepherds are loyal, courageous, and highly trainable dogs that form strong bonds with their owners.'
],

[
'id'=>2,
'name'=>'Golden Retriever',
'image'=>'golden.jpg',
'origin'=>'Scotland',
'lifespan'=>'10-12 years',
'size'=>'Large',
'description'=>'Golden Retrievers are famous for their friendly personality and intelligence. They were originally bred to retrieve game for hunters. Today they are widely used as therapy dogs, guide dogs, and family companions because of their gentle temperament.'
],

[
'id'=>3,
'name'=>'Labrador Retriever',
'image'=>'labrador.jpg',
'origin'=>'Canada',
'lifespan'=>'10-12 years',
'size'=>'Large',
'description'=>'The Labrador Retriever is one of the most popular dog breeds in the world. Labradors are friendly, energetic, and very loyal. They are excellent family pets and are commonly used as service dogs, therapy dogs, and rescue dogs.'
],

[
'id'=>4,
'name'=>'Siberian Husky',
'image'=>'husky.jpg',
'origin'=>'Siberia',
'lifespan'=>'12-14 years',
'size'=>'Medium',
'description'=>'Siberian Huskies are energetic working dogs originally bred to pull sleds in cold climates. They are known for their striking appearance, thick fur, and bright blue eyes. Huskies require plenty of exercise and enjoy outdoor activities.'
],

[
'id'=>5,
'name'=>'Bulldog',
'image'=>'bulldog.jpg',
'origin'=>'England',
'lifespan'=>'8-10 years',
'size'=>'Medium',
'description'=>'Bulldogs are gentle, affectionate, and calm dogs despite their tough appearance. They enjoy spending time with their owners and are known for being loyal family companions.'
],

[
'id'=>6,
'name'=>'Poodle',
'image'=>'poodle.jpg',
'origin'=>'Germany',
'lifespan'=>'12-15 years',
'size'=>'Medium',
'description'=>'Poodles are highly intelligent dogs known for their curly coats and elegant appearance. They excel in obedience training and dog sports and are often considered one of the smartest dog breeds.'
],

[
'id'=>7,
'name'=>'Rottweiler',
'image'=>'rottweiler.jpg',
'origin'=>'Germany',
'lifespan'=>'9-10 years',
'size'=>'Large',
'description'=>'Rottweilers are strong and confident working dogs originally used to herd livestock. They are loyal and protective and can become excellent guard dogs when properly trained.'
],

[
'id'=>8,
'name'=>'Dachshund',
'image'=>'dachshund.jpg',
'origin'=>'Germany',
'lifespan'=>'12-16 years',
'size'=>'Small',
'description'=>'Dachshunds are small dogs with long bodies and short legs. They were originally bred to hunt badgers. They are brave, curious, and energetic dogs despite their small size.'
],

[
'id'=>9,
'name'=>'Beagle',
'image'=>'beagle.jpg',
'origin'=>'England',
'lifespan'=>'12-15 years',
'size'=>'Medium',
'description'=>'Beagles are friendly and curious hunting dogs known for their powerful sense of smell. They were originally used for tracking small game such as rabbits.'
],

[
'id'=>10,
'name'=>'Shih Tzu',
'image'=>'shihtzu.jpg',
'origin'=>'China',
'lifespan'=>'10-16 years',
'size'=>'Small',
'description'=>'Shih Tzus are affectionate companion dogs originally bred for Chinese royalty. They are friendly, charming, and well suited for indoor living.'
],

[
'id'=>11,
'name'=>'Border Collie',
'image'=>'bordercollie.jpg',
'origin'=>'Scotland',
'lifespan'=>'12-15 years',
'size'=>'Medium',
'description'=>'Border Collies are considered the most intelligent dog breed. They are energetic herding dogs that require lots of mental and physical stimulation.'
],

[
'id'=>12,
'name'=>'Doberman Pinscher',
'image'=>'doberman.jpg',
'origin'=>'Germany',
'lifespan'=>'10-13 years',
'size'=>'Large',
'description'=>'Dobermans are powerful and loyal dogs originally bred for protection. They are intelligent and highly trainable and often used in police work.'
],

[
'id'=>13,
'name'=>'Pit Bull',
'image'=>'pitbull.jpg',
'origin'=>'United States',
'lifespan'=>'12-14 years',
'size'=>'Medium',
'description'=>'Pit Bulls are strong and affectionate dogs known for their loyalty to their families. With proper training and socialization they can be loving companions.'
],

[
'id'=>14,
'name'=>'Great Dane',
'image'=>'greatdane.jpg',
'origin'=>'Germany',
'lifespan'=>'7-10 years',
'size'=>'Giant',
'description'=>'Great Danes are known as gentle giants because of their massive size and friendly personality. They are affectionate and calm dogs.'
],

[
'id'=>15,
'name'=>'Boxer',
'image'=>'boxer.jpg',
'origin'=>'Germany',
'lifespan'=>'10-12 years',
'size'=>'Large',
'description'=>'Boxers are energetic, playful, and loyal dogs. They are protective of their families and enjoy interactive play.'
],

[
'id'=>16,
'name'=>'Pomeranian',
'image'=>'pomeranian.jpg',
'origin'=>'Germany',
'lifespan'=>'12-16 years',
'size'=>'Small',
'description'=>'Pomeranians are small fluffy dogs known for their lively personality and thick coat. They are playful and confident.'
],

[
'id'=>17,
'name'=>'Corgi',
'image'=>'corgi.jpg',
'origin'=>'Wales',
'lifespan'=>'12-15 years',
'size'=>'Small',
'description'=>'Corgis are short-legged herding dogs famous for their appearance and intelligence. They are energetic and loyal companions.'
],

[
'id'=>18,
'name'=>'Akita',
'image'=>'akita.jpg',
'origin'=>'Japan',
'lifespan'=>'10-13 years',
'size'=>'Large',
'description'=>'Akitas are powerful and loyal dogs that symbolize protection and good health in Japanese culture.'
],

[
'id'=>19,
'name'=>'Dalmatian',
'image'=>'dalmatian.jpg',
'origin'=>'Croatia',
'lifespan'=>'11-13 years',
'size'=>'Medium',
'description'=>'Dalmatians are famous for their unique spotted coats. They are energetic dogs that require plenty of exercise.'
],

[
'id'=>20,
'name'=>'Saint Bernard',
'image'=>'saintbernard.jpg',
'origin'=>'Switzerland',
'lifespan'=>'8-10 years',
'size'=>'Giant',
'description'=>'Saint Bernards are large rescue dogs known for helping travelers trapped in snowy mountains.'
],

[
'id'=>21,
'name'=>'Samoyed',
'image'=>'samoyed.jpg',
'origin'=>'Russia',
'lifespan'=>'12-14 years',
'size'=>'Medium',
'description'=>'Samoyeds are fluffy white dogs known for their smiling expression and friendly personality.'
],

[
'id'=>22,
'name'=>'Alaskan Malamute',
'image'=>'malamute.jpg',
'origin'=>'Alaska',
'lifespan'=>'10-14 years',
'size'=>'Large',
'description'=>'Alaskan Malamutes are powerful sled dogs bred for strength and endurance in cold climates.'
],

[
'id'=>23,
'name'=>'Shiba Inu',
'image'=>'shibainu.jpg',
'origin'=>'Japan',
'lifespan'=>'12-15 years',
'size'=>'Small',
'description'=>'Shiba Inus are alert and confident dogs known for their fox-like appearance.'
],

[
'id'=>24,
'name'=>'Maltese',
'image'=>'maltese.jpg',
'origin'=>'Malta',
'lifespan'=>'12-15 years',
'size'=>'Small',
'description'=>'Maltese dogs are small companion dogs known for their long white coat and affectionate nature.'
],

[
'id'=>25,
'name'=>'Australian Shepherd',
'image'=>'aussie.jpg',
'origin'=>'United States',
'lifespan'=>'12-15 years',
'size'=>'Medium',
'description'=>'Australian Shepherds are intelligent and hardworking herding dogs that excel in agility and obedience.'
]

];

return view('items.items', compact('items'));

}



public function show($id){

$items = $this->index()->getData()['items'];

foreach($items as $item){
if($item['id']==$id){
return view('items.item-detail', compact('item'));
}
}

abort(404);

}

}