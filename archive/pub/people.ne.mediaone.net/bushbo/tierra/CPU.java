

/*

  the machine in the garden

  file: CPU.java
  created March, 1997 by brian o bush, gearhead

*/


import java.util.Date;
import java.util.Random;


/**
 * a class representing CPUs
 *
 * @version	1.0 March 10 1997
 * @author 	brian o bush, gearhead
**/

class CPU
{
	final boolean FLAWS = false;

	// the instruction set the cpu uses
	Inst0 inst;
    
	// the shared memory space the cpu runs in
	Memory memory;

	// number of errors that have occurred in this cpu
	public int errors;
    
	// the number of instructions the cpu has executed
	public int age;

	// cpu identifier
	public int id;

	// various mutation rates
    public static int getMutationRate;
    public static int setMutationRate;

	// maximum search length for searching for a template
    public static int maxSearchLength;

    private static Random rand;
    private int getMutation;
    private int setMutation;

	// Tom Ray's ancestor
    static final byte ansestor[] = { 1, 1, 1, 1, 4, 2, 3, 
		 3, 24, 28, 0, 0, 0, 0, 7, 25, 29, 0, 0, 0, 1, 8,
		 6, 1, 1, 0, 1, 30, 22, 0, 0, 1, 1, 31, 20, 0, 0, 
		 1, 0, 5, 1, 1, 0, 0, 12, 13, 14, 1, 0, 1, 0, 26, 
		 10, 5, 20, 0, 1, 0, 0, 8, 9, 20, 0, 1, 0, 1, 5, 
		 1, 0, 1, 1, 18, 17, 16, 23, 1, 1, 1, 0, 5 };

	static final byte testorg[] = { 1, 0, 1, 1, 0, 29, 1, 27, 0, 20, 1,
		0, 27, 1, 1, 0, 27, 1, 0, 1, 1, 0, 1, 1, 20, 1, 29, 0, 28, 1,
		1, 28, 0, 0, 0, 29, 1, 0, 0, 28, 1, 27, 1, 28, 1, 0, 0, 27, 1,
		0, 29, 1, 1, 20, 1, 0, 27, 1, 0, 0 , 1, 1 , 1, 0, 1, 1, 0, 1,
		1, 1, 1, 1, 1, 20, 0, 1, 0, 1, 0, 21, 1, 1, 0, 21, 0 , 1, 2};

    static 
    {
        getMutationRate = 10239;
        setMutationRate = 20479;
        maxSearchLength = 128;  // how far to look for a template
        rand = new Random(new Date().getTime()); // seed rand
    }

    /** the size of the memory pool that the CPU accesses */
    public final int size()
    {
        return memory.length();
    }


	/** run the CPU */
    public final void run()
    {
		age++;
		try
		{
			inst.run();
		}
		catch (CPU_Error e)
		{
	//		System.out.print("(e)");
			errors++;
		}
	    return;
    }

	public void setMemory(Memory mem)
	{
		memory = mem;
	}

	/** default CPU constructor */
    public CPU() 
    {
		inst = new Inst0(this);
		age = 0;
		inst.ip = 0;
	}

	/** CPU constructor */
    public CPU(Memory mem) 
    {
        memory = mem;
		inst = new Inst0(this);
		age = 0;
		inst.ip = 0;
        for (int i = 0; i < ansestor.length; i++)
            memory.set(i, ansestor[i]);
    }

	/** CPU constructor that allows one to set its instruction pointer */
	public CPU(Memory mem, int ip) 
    {
        memory = mem;
		inst = new Inst0(this);
		age = 0;
		inst.ip = ip;
        for (int i = 0; i < ansestor.length; i++)
            memory.set(i, ansestor[i]);

//        for (int i = 0; i < testorg.length; i++)
//            memory.set(i, testorg[i]);
    }


	/** mutate a byte */
    private final byte mutate(byte b1)
    {
		if(FLAWS)
		{
			byte b2 = (byte)(rand.nextInt() % 8); // choose a bit
			return (byte)(b1 ^ 1 << b2);  // flip bit
		}
		else return b1;
    }

	/** get a byte from memory, with flaws */
    final byte get(int i)
    {
        byte b = memory.get(i);
        if ((getMutation--) < 0)  
			// decrease getMutation till < 0, then mutate
        {
            b = mutate(b);
            getMutation = rand.nextInt() % getMutationRate;
			// set getMutation with random value [0, getMutationRate]
        }
        return b;
    }

    final void set(int i, byte b)
    {
        if ((setMutation--) < 0) 
			// decrease setMutation till < 0, then mutate
        {
            b = mutate(b);
            setMutation = rand.nextInt() % setMutationRate;
			// get getMutation with random value [0, getMutationRate]

        }
        memory.set(i, b);
    }

}
