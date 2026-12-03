
/*

  the machine in the garden

  file: Memory.java
  created March, 1997 by brian o bush, gearhead

*/

import java.util.Date;
import java.util.Random;


/**
 * a class representing Memory
 *
 * @version	1.0 March 16 1997
 * @author 	brian o bush, gearhead
**/

public class Memory
{
//final int INSTRUCTION_COUNT = 32;
private byte pool[];
private static Random rand;

private byte upperBound; 
// an upper bound on possible values/instructions/structures
// residing in memory

static
{
	rand = new Random(new Date().getTime()); 
}


	Memory(int i)
	{
		pool = new byte[i];
		upperBound = 32; // the number of possible instructions / strutures 
		randomize();
	}


    public final int size()
    {
        return pool.length;
    }

	public final void bound(byte up)
    {
		upperBound = up;
    }

	private final int rangeCheck(int i)
	{
		i %= pool.length;
		if(i<0)i = pool.length + i; // wrap around in memory if neg.
		return i;
	}

	public final void set(int i, byte b)
	{
		if(b >= upperBound) b = (byte)(b % upperBound); 
		// prevents memory from placing anything but instructions
		
		pool[rangeCheck(i)] = b;
	}

	public final byte get(int i)
	{
		return pool[rangeCheck(i)];
	}


	private void randomize()
	{
		for (int i = 0; i < pool.length; i++) 
		{
			pool[i] = (byte) (Math.abs(rand.nextInt()) % upperBound);
		}

	}

	
	public void dump(int addr)
	{
		for(int i = 0; i < pool.length; i++)
		{
			if((i & 7) == 0) System.out.println("");
			System.out.print(get(i) + "\t");
		}
	}

	/*
	public void dump(int addr, int num)
	{
		if((addr + num) < pool.length)
		{
			for(int i = 0; i < pool.length; i++)
			{
				if((i & 8) == 0) System.out.println("");
				System.out.print(get(i) + "\t");
			}
		}
		else System.out.print("Attempted to dump memory, invalid request");

	}

*/

	/** count the instructions in the population **/

	public void instructionStats()
	{
		int [] instructions;

		instructions = new int[upperBound];  // number of instructions = 32

		for(int i = 0; i < pool.length; i++)
		{
			if((pool[i] >= 0) || (pool[i] < upperBound)) 
				instructions[pool[i]]++;
		}

		for(int i=0; i < instructions.length; i++)
		{
			System.out.print(i + ": " + instructions[i] + " \n" );
		}
		System.out.println("");
	}



	public String toString()
    {
        String string = "";
        for (int i = 0; i < pool.length; i++)
            string += pool[i] + " ";
        return string;
    }


	public int length()
	{
		return pool.length;
	}


	public static void main(String[] args)
	{
		Memory mycore = new Memory(256);
		mycore.set(0, (byte)0);
		mycore.dump(0);

		System.out.println("");
		mycore.instructionStats();

	}

}
