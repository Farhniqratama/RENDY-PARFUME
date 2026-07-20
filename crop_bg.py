from PIL import Image

def crop_transparent(image_path, output_path):
    img = Image.open(image_path).convert("RGBA")
    
    # Get bounding box of non-transparent pixels
    bbox = img.getbbox()
    if bbox:
        # Crop the image to the bounding box
        cropped_img = img.crop(bbox)
        
        # Add a small padding (e.g., 20 pixels) to avoid cutting the edges too tight
        padding = 20
        width, height = cropped_img.size
        new_size = (width + 2 * padding, height + 2 * padding)
        
        new_img = Image.new("RGBA", new_size, (255, 255, 255, 0))
        new_img.paste(cropped_img, (padding, padding))
        new_img.save(output_path, "PNG")
        print("Cropped successfully!")
    else:
        print("Image is entirely transparent, nothing to crop.")

crop_transparent('public/rendyparfume.png', 'public/rendyparfume.png')
