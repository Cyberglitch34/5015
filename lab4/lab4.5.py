#5. Python program to determine the percentage of “GC” contents (G+C/(A+T+G+C)) in “dna1.dat”. Save your output to “dna1-gcCount.txt”.

# Open and read the DNA sequence from the file
dnaIn = open("public_html/5015/lab4/dna1.dat")
contents = dnaIn.read()
dnaIn.close()

# Get total number of DNA bases using length of string in DNA file
totalDNABases = len(contents) 

#Method to calculate percentage of GC content in DNA file
def gc_content(contents):
    totalC = contents.count("C")
    totalG = contents.count("G")
    totalDNABases = len(contents)
    totalGC = totalG + totalC
    return float(totalGC/totalDNABases) #Percentage formula

# Write the GCcount percentage to "dnaOut.txt"
f = open("public_html/5015/lab4/dna1-gcCount.txt", "w")
f.write("The percentage of GC content is " +'{:.02%}'.format(gc_content(contents)))
f.close()

