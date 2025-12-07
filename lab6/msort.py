def merge_sort(arr1, arr2):
    sorted_list = []
    i = j = 0
    # Merge the two sorted halves
    while i < len(arr1) and j < len(arr2):
        if arr1[i] < arr2[j]:
            sorted_list.append(arr1[i])
            i += 1
        else:
            sorted_list.append(arr2[j])
            j += 1
    
    # If there are remaining elements in arr1
    while i < len(arr1):
        sorted_list.append(arr1[i])
        i += 1
    
    # If there are remaining elements in arr2
    while j < len(arr2):
        sorted_list.append(arr2[j])
        j += 1

    return sorted_list