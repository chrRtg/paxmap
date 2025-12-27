#!/bin/bash

find . -type f -name "*.png" | while read img; do
   webp_img="${img%.png}.webp"
   cwebp -q 80 "$img" -o "$webp_img"
   echo "Converted: $img -> $webp_img" 
done
