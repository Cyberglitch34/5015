from msort import merge_sort
import random
import time

# Bubble Sort 
def bubble_sort(arr):
    n = len(arr)
    for i in range(n):
        for j in range(0, n - i - 1):
            if arr[j] > arr[j + 1]:
                arr[j], arr[j + 1] = arr[j + 1], arr[j]
    return arr

# Create Random Set
halfSize = 2500
halfList1 = [random.randint(1, 100000) for _ in range(halfSize)]
halfList2 = [random.randint(1, 100000) for _ in range(halfSize)]
fullList = halfList1 + halfList2

set1 = halfList1
set2 = halfList2
fullSet = fullList

# Initialize an empty string to store results
output = ""

# Bubble Sort the Full Set
start_bubble = time.time()
bubble_sort(fullSet)
end_bubble = time.time()
fullBubbleTime = end_bubble - start_bubble
output += f"\nBubble Sort Entire List: {fullBubbleTime:.4f} seconds\n"

# Sort each set and measure the time taken for bubble sort
start_set1 = time.time()
bubble_sort(set1)  # Sort the First Half
end_set1 = time.time()
bubbleTime1 = end_set1 - start_set1

start_set2 = time.time()
bubble_sort(set2)  # Sort the second half
end_set2 = time.time()
bubbleTime2 = end_set2 - start_set2

# Add the elapsed times for bubble sort to the output string
output += f"\nBubble Sort Set 1: {bubbleTime1:.4f} seconds\n"
output += f"Bubble Sort Set 2: {bubbleTime2:.4f} seconds\n"

# Now, merge the two sorted sets using the imported merge sort function
start_merge = time.time()
merge_sorted_list = merge_sort(set1, set2)  # Merging both sorted sets
end_merge = time.time()

# Add the elapsed time for merging to the output string
mergeTime = end_merge - start_merge
output += f"Merge Sort Sets  : {mergeTime:.4f} seconds\n"

# Add the total elapsed time to the output string
totalTime = bubbleTime1 + bubbleTime2 + mergeTime
output += f"Overall Runtime  : {totalTime:.4f} seconds\n"

# Verify that the merged sorted list is identical to the full set
are_equal = merge_sorted_list == fullSet
output += f"\nAre the outputs equal? {are_equal}\n"

# Calculate the P factor and add to the output string
p = fullBubbleTime / totalTime
output += f"P factor is {p:.2f}\n"

# Open the file, write the output, and close it
f = open('public_html/5015/lab6/results.txt', 'w')  
f.write(output)  
f.close()  