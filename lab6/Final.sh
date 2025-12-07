

# Loop through N values (100 to 5000 in steps of 100) using the best performing ikj
for N in {100..5000..100}; do
    # Compile and run matrix.c for each variant 5 times with the current N
    
        cp ikj.c matrix.c
        gcc -DN=$N -o matrix matrix.c
        ./matrix
    done
