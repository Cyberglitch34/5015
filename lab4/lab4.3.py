# 3. Compose a Python program to compute the reverse complement of file “dna1.dat”. Save your output to “dna1-revComplement.txt”.

# Open and read the DNA sequence from the file
dnaIn = open("public_html/lab4/dna1.dat", "r")
contents = dnaIn.read().strip()
dnaIn.close()

#Function that calculates the reverse complement of a DNA sequence.
def reversed_complement(dna):
    complement = {"A": "T", "C": "G", "G": "C", "T": "A"}
    return "".join([complement[base] for base in dna[::-1]])

# Compute the reverse complement
reverse_complement_sequence = reversed_complement(contents)

# Write the reverse complement to "dna1-revComplement.txt"
f = open("public_html/lab4/dna1-revComplement.txt", "w")
f.write(f"Reverse complement sequence:\n{reverse_complement_sequence}")
f.close()
