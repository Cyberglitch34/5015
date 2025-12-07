# Python “evaluator”

import numpy as np  # Import numpy for matrix operations and random number generation

# Input control variables
Nm = 10 # Size of the matrix
R = 5    # Number of repeats 
output = '/home/TU/tug59843/public_html/5015/lab6/'  # Save output files to this path

# Generate M1 and M2 using random values (NxN matrix)
M1 = np.random.rand(Nm, Nm)  # Generates a Nm x Nm matrix with random values
M2 = np.random.rand(Nm, Nm)

# Function to perform matrix multiplication with i-j-k loop
def mult_i_j_k(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for i in range(Nm):
        for j in range(Nm):
            for k in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# Function to perform matrix multiplication with i-k-j loop
def mult_i_k_j(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for i in range(Nm):
        for k in range(Nm):
            for j in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# Save output to file with correct path
def save_output(filename, Mout):
    np.savetxt(output + filename, Mout)

# Compare two output files with correct path
def compare_files(file1, file2):
    Mout1 = np.loadtxt(output + file1)
    Mout2 = np.loadtxt(output + file2)
    if np.allclose(Mout1, Mout2):
        print(f"No differences between {file1} and {file2}")
        return False
    else:
        print(f"Differences found between {file1} and {file2}")
        return True

# Main code execution
# Run i-j-k permutation and save the result
Mout_ijk = mult_i_j_k(M1, M2, Nm)
save_output("mout1.txt", Mout_ijk)

# Run i-k-j permutation and save the result
Mout_ikj = mult_i_k_j(M1, M2, Nm)
save_output("mout2.txt", Mout_ikj)

# Compare the two outputs
if compare_files("mout1.txt", "mout2.txt"):
    print("Differences found. Terminating...")
else:
    print("Outputs match. Proceeding with other permutations...")

# Now build the remaining 4 permutations:

# j-i-k loop
def mult_j_i_k(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for j in range(Nm):
        for i in range(Nm):
            for k in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# j-k-i loop
def mult_j_k_i(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for j in range(Nm):
        for k in range(Nm):
            for i in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# k-i-j loop
def mult_k_i_j(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for k in range(Nm):
        for i in range(Nm):
            for j in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# k-j-i loop
def mult_k_j_i(M1, M2, Nm):
    Mout = np.zeros((Nm, Nm))
    for k in range(Nm):
        for j in range(Nm):
            for i in range(Nm):
                Mout[i, j] += M1[i, k] * M2[k, j]
    return Mout

# Run the remaining permutations and save results
Mout_jik = mult_j_i_k(M1, M2, Nm)
save_output("mout3.txt", Mout_jik)

Mout_jki = mult_j_k_i(M1, M2, Nm)
save_output("mout4.txt", Mout_jki)

Mout_kij = mult_k_i_j(M1, M2, Nm)
save_output("mout5.txt", Mout_kij)

Mout_kji = mult_k_j_i(M1, M2, Nm)
save_output("mout6.txt", Mout_kji)

# Compare all output files
compare_files("mout1.txt", "mout3.txt")
compare_files("mout1.txt", "mout4.txt")
compare_files("mout1.txt", "mout5.txt")
compare_files("mout1.txt", "mout6.txt")
