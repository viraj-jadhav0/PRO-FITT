//simulation of Banker's algorithm for deadlock avidance
//Check given allocation state is safe or not

#include <ctype.h>
#include <stdio.h>

int avail[10]={3,3,2},work[10];
int max[10][10]={{7,5,3},{3,2,2},{9,0,2},
		 {2,2,2},{4,3,3}};
int alloc[10][10]={{0,1,0},{2,0,0},{3,0,2},
		   {2,1,1},{0,0,2}};
int finish[10], need[10][10];
int safeseq[10],ssi=-1;
int m=3,n=5,i,j;

void get_alloc_state();
void print_safess();
void main()
{ char ch;
  int p;
  get_alloc_state();  
  if (safe_state())
   { printf("\nSystem is in safe sate...");
	print_safess();
   }
  else
	printf("\nSystem is not in safe state...");
}//main

void get_alloc_state()
{
 printf("\nEnter number of resource types : ");
 scanf("%d",&m);
 printf("\nEnter number of instances avail of each resource type:\n");

 for (j=0; j<m; j++)
 { printf("Resource %d: ",j); scanf("%d",&avail[j]);
 }

 //get max
 printf("\nHow many processes: "); scanf("%d",&n);
 printf("\nEnter maximum demand by each process\n");
 for (i=0; i<n; i++)
 { printf("Process %d: ",i);
   for (j=0;j<m; j++) scanf("%d",&max[i][j]);
 }

 //get alloc
 printf("\nEnter allocation by each process\n");
 for (i=0; i<n; i++)
 { printf("Process %d: ",i);
   for (j=0;j<m; j++) scanf("%d",&alloc[i][j]);
 }
 

 //calcu need
 printf("\nNeed by each process\n");
 for (i=0; i<n; i++)
 { printf("Process %d: ",i);
   for (j=0;j<m; j++)
   { need[i][j]=max[i][j]-alloc[i][j];
     printf("%4d",need[i][j]);
   }
   printf("\n");
 }//for
}//get_alloc_state

safe_state()
{   int found;
  
  //       let finish[i]=false for all i
  for (j=0; j<m; j++) work[j]=avail[j];
  for (i=0; i<n; i++) finish[i]=0;

  \
           finish[i]=false and need[i]<=work
 do
 {
  found=0;
  for (i=0; i<n; i++)
   if (finish[i]==0 && need_lte_work(i))
    { finish[i]=1; //Step3: set finish[i]=true
      for (j=0; j<m; j++) // set work=work+alloc[i]
	work[j]=work[j]+alloc[i][j];
      safeseq[++ssi]=i;
      found=1;  break;
    }
  if (found==0)  
  { for (i=0; i<n; i++)
     if (finish[i]==0)
      return(0); 
    return(1);
   }
 } while(1);
}

need_lte_work(int i)
{  for (j=0; j<m; j++)
	 if (need[i][j]>work[j])
	   return(0);
  return(1);
}
 
void print_safess()
{
  printf("\nSafe Sequence : ");
  for (i=0; i<=ssi; i++)
	printf("%4d",safeseq[i]);
}

