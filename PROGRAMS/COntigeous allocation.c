
#include <stdio.h>
#include <conio.h>
#include <stdlib.h>

#define SIZE 100

struct direntry
{
int flag;
char fname[14];
int start,nblk;
}dir[20];

int bitvector[SIZE],di;

void printbitvector()
{
int i;
for(i=0;i<SIZE;i++)
	printf("%d ",bitvector[i]);
}

void main()
{
int ch1=0,i,j,previ,n,cnt;
char fname[14];
for(i=0;i<SIZE;i++)
 bitvector[i]=random(2);
clrscr();
while(ch1!=5)
{
 printf("\n\n1. Print Bit Vector");
 printf("\n2. Create File");
 printf("\n3. Print Directory");
 printf("\n4. Delete File");
 printf("\n5. Exit");
 printf("\nEnter Your Choice : ");
 scanf("%d",&ch1);
 switch(ch1)
 {
  case 1 :
   printbitvector();
   break;
  case 2 :
    printf("\nEnter A Filename : ");
    scanf("%s",fname);
    printf("\nEnter The Number of Blocks To Allocate : ");
    scanf("%d",&n);
    for(di=0;di<20;di++) //create directory entry
    if(dir[di].flag==0) //find free dir entry
     { strcpy(dir[di].fname,fname);
       dir[di].flag=1; break;
     }

    for(i=0;i<SIZE;i++)
    { if(bitvector[i]==0)
      { cnt=1; j=i+1;
	while(cnt!=n) //find contiguous free blocks
	{ if(bitvector[j]==1) break;
	   cnt++; j++;
	}
	if(cnt==n) //found conti n blocks
	{ for(j=i;j<(i+cnt);j++) //allocate blocks
	   bitvector[j]=1;
	  dir[di].start=i;
	  dir[di].nblk=n;
	  break;
	}
      }//if
    }//for

    break;
  case 3 :
   printf("\nDirectory : ");
   printf("\n-------------------");
   printf("\nFilename\tStart\tnblocks");
   printf("\n--------------------");
   for(j=0;j<20;j++)
   if(dir[j].flag==1)
    printf("\n%s\t\t%d\t%d",dir[j].fname,dir[j].start,dir[j].nblk);
    printf("\n--------------------");
   break;
  case 4:
    printf("Enter filename to delete:");
    scanf("%s",fname);
    for(j=0;j<20;j++)
     if(stricmp(dir[j].fname,fname)==0)
     { i=dir[j].start; cnt=0;
       while(cnt<dir[j].nblk)
       { bitvector[i]=0;
	 i++; cnt++;
       }
       dir[j].flag=0;
       break;
     }

    break;
  }//switch
 }//while
}