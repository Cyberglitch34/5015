# 1.Calculate the total number of DNA bases, and totals for ‘A’, ‘C’, ‘G’, ‘T’ bases individually and saves output to “dna1-baseCount.txt”

# Open and read the DNA sequence from the file
dnaIn = open("public_html/5015/lab4/dna1.dat")
contents = dnaIn.read()
dnaIn.close()

totalA = contents.count("A") #Count A's in DNA sequence
totalC = contents.count("C") #Count C's in DNA sequence
totalG = contents.count("G") #Count G's in DNA sequence
totalT = contents.count("T") #Count T's in DNA sequence
totalDNABases = len(contents)

#Results Written and Printed to “dna1-baseCount.txt”
f = open("public_html/5015/lab4/dna1-baseCount.txt", "w")
f.write(f"Total DNA Bases: {totalDNABases}\n")
f.write(f"Total A: {totalA}\n")
f.write(f"Total C: {totalC}\n")
f.write(f"Total G: {totalG}\n")
f.write(f"Total T: {totalT}\n")
f.close()