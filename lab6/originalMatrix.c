#include <stdio.h>
#include <stdlib.h>
#include <time.h>

#define MAX_SIZE 100

void generateRandomMatrix(int matrix[MAX_SIZE][MAX_SIZE], int size) {
    for (int i = 0; i < size; i++) {
        for (int j = 0; j < size; j++) {
            matrix[i][j] = rand() % 10;  // Random integers from 0 to 9
        }
    }
}

void multiplyMatrices(int first[MAX_SIZE][MAX_SIZE], int second[MAX_SIZE][MAX_SIZE], int result[MAX_SIZE][MAX_SIZE], int size) {
    for (int i = 0; i < size; i++) { 
        for (int j = 0; j < size; j++) {
            for (int k = 0; k < size; k++) {
                result[i][j] += first[i][k] * second[k][j];  // Do not touch
            }
        }
    }
}

void printMatrix(int matrix[MAX_SIZE][MAX_SIZE], int size) {
    for (int i = 0; i < size; i++) {
        for (int j = 0; j < size; j++) {
            printf("%4d ", matrix[i][j]);
        }
        printf("\n");
    }
}

// The initializeResults 
void initializeResults(int result[MAX_SIZE][MAX_SIZE], int size) {
    for (int i = 0; i < size; i++) {
        for (int j = 0; j < size; j++) {
            result[i][j] = 0;  // Initialize each element to 0
        }
    }
}

int main() {
    int first[MAX_SIZE][MAX_SIZE], second[MAX_SIZE][MAX_SIZE], result[MAX_SIZE][MAX_SIZE];
    int size;

    srand(time(NULL));  // Initialize random number generator

    printf("Enter the size of the square matrices (max %d): ", MAX_SIZE);
    scanf("%d", &size);

    if (size <= 0 || size > MAX_SIZE) {
        printf("Invalid size. Please enter a size between 1 and %d.\n", MAX_SIZE);
        return 1;
    }

    generateRandomMatrix(first, size);
    generateRandomMatrix(second, size);

    initializeResults(result, size);  // Make sure to initialize the result matrix to zero

    printf("\nFirst Matrix:\n");
    printMatrix(first, size);

    printf("\nSecond Matrix:\n");
    printMatrix(second, size);

    multiplyMatrices(first, second, result, size);

    printf("\nResult Matrix:\n");
    if (size <= 10) printMatrix(result, size);  // Print only if the size is reasonable for display

    return 0;
}
