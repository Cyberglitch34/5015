#6. Python program to calculate the hamming distance between “dna1.dat” and “dna2.dat”. Save your output to “hammingOut.txt”. 

#Read dna1.dat
dnaIn1 = open("public_html/5015/lab4/dna1.dat")
content1 = dnaIn1.read()
dnaIn1.close()

#Read dna2.dat
dnaIn2 = open("public_html/5015/lab4/dna2.dat")
content2 = dnaIn2.read()
dnaIn2.close()

# Method to compare two DNA sequences from two strings (content1, content2) and count differences using one scan zip (quickest way only one scan)
def hammingZip(content1, content2):
    return len([(x, y) for x, y in zip(content1, content2) if x != y])

# Output
f = open("public_html/5015/lab4/hammingOut.txt", "w")
f.write(f"The hamming count is: {hammingZip(content1, content2)}")
f.close()

#Method to compare two DNA sequences from two strings (content1, content2) and count differences (long way)
#def hamming(content1,content2):
    #dnaLength = len(content1)
    #hammingCount = 0
    #for i in range (dnaLength):
        #if content1[i] != content2[i]:
            #hammingCount += 1
    #return hammingCount

#Output
#f = open("public_html/lab4/hammingOut.txt", "w")
#f.write(f"The hamming count is: {hamming(content1,content2)}")
#f.close()