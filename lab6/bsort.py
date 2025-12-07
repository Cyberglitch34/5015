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

unsorted_list = []
for i in range(5000):
        unsorted_list.append(random.random())

full_list = unsorted_list
#print(unsorted_list)

# Time the bubble sort process
start_time = time.time()  
bubble_sort(full_list) 
print(full_list) 
end_time = time.time() 
elapsed_time = end_time - start_time

#print(len(full_list))
#Print the elapsed time to perform Bubble Sort
print("Bubble Sort Elapsed Time:", elapsed_time)


