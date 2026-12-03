

/**

  the machine in the garden

  file: Inst0.java
  created March, 1997 by brian o bush, gearhead

  the machine in the garden. a time will come when machines
  will blend into the natural. that time is upon us. machines
  will no longer be designed, but will grow. this experimental 
  system will harness the evolutionary power that shall allow this
  artificial genesis to begin.

  credit: this work is highly influenced by Tom Ray's work and
  design of Tierra. this language definition is similar to the 
  one that Tom first used. 

  in an autumn of fear
  in a harvest of pain
  in a garden of evil
  the machine in the garden

**/



/**
 * a class representing Inst0
 *
 * @version	1.0 March 10 1997
 * @author 	brian o bush, gearhead
**/

public class Inst0
{
    final int STACK_SIZE = 8;
    final int SEARCH_CLOSEST = 0;
    final int SEARCH_FORWARD = 1;
    final int SEARCH_BACKWARD = -1;
    final int MAX_TEMPLATE_LENGTH = 8;


    int ip; /** instruction pointer **/
    
	int a;  /** registers a and b **/
    int b;
/**         
In general, the a and b registers are used to hold addresses, which
refer to locations in the soup.  Values contained in the a and b registers
are maintained as positive integers, modulus SoupSize.  
**/

	int c; /** registers c and d **/
    int d;

/**	
The c and d
registers are generally used to hold numbers, which may be either positive or
negative.  Values contained in the c and d registers are forced to remain
in the range -SoupSize to SoupSize.  Any operation which causes the values
in the c or d registers to stray out of this range will cause the value
in the register to be reset to zero.
**/

    int stack[]; /** the stack itself, size is defined by STACK_SIZE **/
    int sp;		/** stack pointer **/

	byte flag;
/**
Many of the instructions will fail under certain conditions, which are
specified for each instruction in the following discussion.  Any time an
instruction fails, it does nothing, other than to increment the instruction
pointer, decrement the instruction bank, and set the flag register (to the
value 1).  Any time and instruction does not fail, it clears the flag register
(to the value 0).  All instructions clear the flag on success, and set the
flag on failure.  
**/
    CPU cpu;


	/** 
	check the registers (a,b,c,d) to see if they are valid and if not
	reset them.
	**/
	final void doRegs()
	{
		int size = cpu.size();
		// check registers a and b, must be positive integers, modulus Soupsize
		if(a < 0) a = -a;
		a = a % size;

		if(b < 0) b = -b;
		b = b % size;

		// now check c and d, must be in [-Soupsize, Soupsize], 
		// if not set to zero
		if((c > size) || (c < -size)) c = 0;
		if((d > size) || (d < -size)) d = 0;
	}

	/** 
	flaws happen when transfering data between registers
	**/
	final int flaw(char regname)
	{
		// nothing here yet,... but take the regname and
		// if flaw mutation generate randomSourceReg(regname)
		// which generates a random source register that is 
		// not regname.

		// I DON'T KNOW IF THIS IS NEEDED OR NOT, WE WILL SEE
		return 1;
	}

	/**
	zero c
    this instruction sets the c register to zero.  
	It also increments the instruction pointer one place.  
	There are no conditions under which this instruction fails. 
	**/
    final void zero()
    {
		System.out.println("zero");
        c = 0;
    }


	/**
	
	  request memory from soup OS... lets hold off on this for now.

	**/
    final void alloc()
    {
		System.out.println("alloc");
	/**      
		int i = c % CPU.maxAllocSize;
        if (cpu.daughter != null)
            throw new CPU_Error("alloc: prev alloc not yet divided");
        if (i <= 0)
            throw new CPU_Error("alloc: bad size");
        cpu.daughter = allocFunction(i);
        a = cpu.daughter.memory.start - cpu.memory.start;
	**/
    }


	/**
	move c to d
	this instruction copies the contents of the c 
	register into the d register, leaving the value 
	in c intact.  [ a possible FLAW may cause the source register 
	to actually be b or d and the destination register 
	to actually be c or a.] mutation:

	there are no conditions that can cause this instruction 
	to fail.
	**/

    final void mov_cd()
    {
		System.out.println("mov_cd");
        d = c;
    }


	/**
	move a to b
	this instruction copies the contents of the a register 
	into the b register, leaving the value in a intact.  
	the flaw may cause the source register to actually be b
	or d and the destination register to actually be c or a.  
	there are no conditions that can cause this instruction to
	fail.
	**/

    final void mov_ab()
    {
		System.out.println("mov_ab");
		// b = flaw("a");    //  <<--example, but
		// a flag check is cheaper than a function call
		// if(flawnow) { b = flaw("a"); } else b = a;
        b = a;
    }


	// the following two instructions were added to increase cpu 
	// intervention with memory

	/** move c to [a] **/
    final void mov_cia()  
    {
		System.out.println("mov_cia");
	    cpu.set((int)cpu.get(a), (byte)c);  // cpu.set(pos, byte)
	}


	/** move [a] to c **/
	final void mov_iac()  
    {
		System.out.println("mov_iac");
	    c = cpu.get(a);
	}


	/**
	move [b] to [a]
	this instruction copies one instruction in the soup 
	to another location in the soup.  the source instruction 
	is at the address contained in the b register, and the 
	destination is the address contained in the a register.

    this instruction could fail under the following 
	circumstances:  a) if the source and destination 
	addresses are the same and  b) if either the source or 
	destination addresses are outside the soup.
	**/
    final void mov_iba()  // throws CPU_Error?
    {
		System.out.println("mov_iba");
		
		// should we use relative addressing? i.e. limit the distance
		// of access... options (1) local or (2) global.

        cpu.set(a, cpu.get(b));  // this is the only instruction that 
		// accesses memory directly, but there is no communication between 
		// memory and the cpu

		/** 
		p. 399 of Alife II by Tom Ray suggests conservation of
		information (among others), by moving the element in b to a, 
		and the zeroing the contents of b.
		so this instruction would be followed by cpu.set(b, 0);
		**/

    }



	/**	     
	this instruction causes the instruction pointer to be 
	redirected to the instruction following the nearest occurrence 
	of the template complementary to the template that follows 
	the jmp instruction.  The template is defined as the group 
	of consecutive nops (nop0 or nop1) that immediately follow the
	jmp instruction.  The size of the template is just the 
	number of consecutive nops that follow the jmp instruction.  
	The target template can be larger than the source template 
	(the entire source template must be matched, but it may match 
	to a sub-template in the target template).
	**/

    final void jmp() // move ip to template
    {
		System.out.println("jmp");

        ip = search(ip, SEARCH_CLOSEST);
		doRegs();
    }

	/** get instruction from the soup where the ip is pointing **/
    private final byte fetch()
    {
        return (byte)(cpu.get(ip++) & 31);
    }


	/** divide mother from daughter... not now **/
    final void divide()
    {
		System.out.println("divide");

	/**
	if (cpu.daughter == null)
            throw new CPU_Error("divide: no prev alloc");
        cpu.sibsPool.insertCpu(cpu.daughter);
        cpu.daughter = null;
		**/
        return;
    }

	/**
     this instruction causes the a register to contain 
	 the address of the instruction following the nearest 
	 occurrence (backwards in the soup) of the template 
	 complementary to the template that follows the adrb 
	 instruction. 
	**/
    
	final void adrb()
    {
		System.out.println("adrb");
        a = search(ip, SEARCH_BACKWARD); // search backwards (-1)
		doRegs();
    }


	/** bound the instruction pointer **/
	final int boundip(int i)
	{
		i = i % cpu.size();
		if (i < 0) i = cpu.size() + i;
		return i;
	}

	/**
	this instruction causes the value at the top of the 
	stack to be popped into the instruction pointer and 
	the stack pointer to be decremented (modulus
	STACK_SIZE).  there are no conditions under which 
	this instruction fails.
	**/

    final void ret()
    {
		System.out.println("ret");
        ip = boundip(pop());
    }


	/**
     this instruction flips the low order bit of the c register.  
	 There are no conditions under which this instruction fails.
    **/
    final void or1()
    {
		System.out.println("or1");
        c = c ^ 1;
    }


	/**
     this instruction increments (adds one to) the value in 
	 the c register, placing the result in the c register.  
	 There are no conditions under which this instruction fails.
	**/

    final void inc_c()
    {
		System.out.println("inc_c");
        c++;
		doRegs();
    }


	/**
     this instruction decrements (subtracts one from) the value 
	 in the c register, placing the result in the c register.  
	 There are no conditions under which this instruction fails.
	**/

    final void dec_c()
    {
		System.out.println("dec_c");
        c = c - 1;
		doRegs();
    }

	/**
	this instruction causes the a register to contain 
	the address of the instruction following the nearest 
	occurrence (forwards in the soup) of the template 
	complementary to the template that follows the adrf 
	instruction. 
	**/

    final void adrf()
    {
		System.out.println("adrf");
        a = search(ip, SEARCH_FORWARD);  // search forward (1)
		doRegs();
    }

	/**
	this instruction will increment the instruction pointer by 
	one if the value in the c register is zero, or by two if 
	the c register contains any other value (this means that 
	the instruction following this one will be executed only if 
	the value in the c register is zero).  There are no
	conditions under which this instruction fails.
	**/

    final void if_cz()
    {
		System.out.println("if_cz");
        if (c != 0)
            ip++;
    }

	/**
     this instruction increments (adds one to) the value in 
	 the a register, placing the result in the a register.  
	 there are no conditions under which this 
	 instruction fails.
	**/

    final void inc_a()
    {
		System.out.println("inc_a");
        a++;
		doRegs();
    }

	/**
     this instruction increments (adds one to) the value 
	 in the b register, placing the result in the b 
	 register.  there are no conditions under which
	 this instruction fails.

	**/

    final void inc_b()
    {
		System.out.println("inc_b");
        b++;
		doRegs();
    }

	/** push **/
    final void push(int i)
    {
        stack[sp] = i;
        sp = ++sp % 8;
    }

	/** pop **/
    final int pop()
    {
        return stack[sp = ((sp += -1) < 0) ? (sp + 8) : sp];
    }

	/**
	this instruction causes the instruction pointer to be 
	redirected to the instruction following the nearest 
	occurrence (backwards in the soup) of the template 
	complementary to the template that follows the jmp 
	instruction.  
	**/

    final void jmpb()
    {
		System.out.println("jmpb");
        ip = search(ip, SEARCH_BACKWARD);
		doRegs();
    }


	// find template
    final int search(int address, int direction) throws CPU_Error
    {
        if (direction == SEARCH_CLOSEST) // find the nearest
        {
            int addr;
            int fwdaddr = address;
            int bkaddr = address;
            boolean forwards = true;
            boolean backwards = true;
            
			
			try
            {
                fwdaddr = search(address, SEARCH_FORWARD); // find forward
            }
            catch (CPU_Error e1)
            {
                forwards = false;
            }

            try
            {
                bkaddr = search(address, SEARCH_BACKWARD); // find backwards
            }
            catch (CPU_Error e2)
            {
                backwards = false;
            }


            if (backwards && forwards) // if both directions have matching templates
			{
                addr = (address - bkaddr <= fwdaddr - address) ? bkaddr : fwdaddr;
//				System.out.println("found matching templates both f and b, winner " + addr);
			}
            else if (backwards) // template found backwards
			{
                addr = bkaddr;
//				System.out.println("found template backwards at" + addr);
			}
            else 
            {
                if (!forwards) // if not found forward,... throw error
                    throw new CPU_Error("template not found");
                addr = fwdaddr; // template found forwards
//				System.out.println("found template forwards at " + addr);
            }
            return addr;
        }


		/** compute length of template and its complement **/

		int templateLength =0;
		int currentAddr = address;
		byte currentInst = cpu.get(currentAddr);

		// if the instruction is not a nop throw exception...
		if(currentInst > 1) 
		{
//			System.out.println("no template following adr");
			throw new CPU_Error("Template does not exist");
		}

		byte compTemplate[] = new byte[MAX_TEMPLATE_LENGTH];

		for(int i=0; i < MAX_TEMPLATE_LENGTH; i++, currentAddr++)
		{
			byte b1;
			if((currentInst = (byte)(cpu.get(currentAddr))) <= 1) // if a nop...
			{
//				System.out.println("\ttemplate at addr " + currentAddr + " (" + currentInst + ")");
				compTemplate[i] = (byte)(currentInst ^ 1); // flip last bit
				templateLength++;
			}
			else break;
		}


		String test=" ";
		for(int j=0; j<templateLength; j++)
		{
			test += compTemplate[j] + " ";
		}
//		System.out.println("template length is " + templateLength + " ( search for " + test + ")");

		/** now find the template **/
		int j;

        if (direction == SEARCH_FORWARD)
        {
//			System.out.println("--searching FORWARDS--");
            for (int i2 = templateLength; Math.abs(i2) < CPU.maxSearchLength; i2++)
            {
                byte b1;
                for(j = 0; j < templateLength; j++)
				{
					if(compTemplate[j] != (b1 = cpu.get(currentAddr + i2 + j)))
					{ 
//						System.out.print("*" + j + " ");
						break;
					}

//					else System.out.println("\t\tmatch at " + (currentAddr + i2 + j));
				}
				if(j == templateLength) 
				{
//					System.out.println("\t\t\tF->return address " + (currentAddr + i2 + templateLength));
					return (currentAddr + i2 + templateLength);
				}
			}
		}

        else // direction is backwards
        {
//			System.out.println("--searching BACKWARDS--");

			// templateLength + 2 gets the pointer beyond the template + instruction 
            for (int j2 = templateLength + 2; Math.abs(j2) < CPU.maxSearchLength; j2++)
            {
                byte b1;
                for(j = 0; j < templateLength; j++)
				{
//					System.out.println("looking at address: " + (currentAddr - j2 -j));
					if(compTemplate[templateLength - j - 1] != (b1 = cpu.get(currentAddr - j2 - j)))
					{ 
//						System.out.print("*" + j + " ");
						break;
					}

//					else System.out.println("\t\tmatch at " + (currentAddr - j2 - j) + "(" + (templateLength - j - 1) + ")");
				}

				if(j == templateLength) 
				{
//					System.out.println("\t\t\tB->return address (" + currentAddr + " " + (j2-templateLength) + " "+ j + " +1 " + (currentAddr - (j2-templateLength) - j + 1) + ")" );
					return (currentAddr - (j2-templateLength) - j + 1);
				}
			}
        }
        throw new CPU_Error("template not found");
    }


	/**
	this instruction subtracts the value in the c register 
	from the value in the a register, placing the result in 
	the c register.  There are no conditions under which this 
	instruction fails.
	**/
    final void sub_aac()
    {
		System.out.println("sub_aac");
        a = a - c;
		doRegs();
    }


	// class constructor
    public Inst0(CPU cPU)
    {
        stack = new int[8]; // init stack
        cpu = cPU;			// this class belongs to which CPU?
    }

	/** 
	These two instructions are no-ops, they do nothing, 
	other than to increment the instruction pointer one place. 
	There are no conditions under which these instructions fail.
	**/

    final void nop0()
    {
		System.out.println("nop0");
    }

    final void nop1()
    {
		System.out.println("nop1");
    }

	/** 
	this instruction shifts all bits of the c register one 
	position to the left, replacing the rightmost (low order) 
	bit with a zero (this is a binary multiply by two).  
	There are no conditions under which this instruction fails.
	**/

    final void shl()
    {
		System.out.println("shl");
        c = c << 1;
    }

	/**
    this instruction behaves identically to the jmp instruction, 
	with the one difference that the address following the tempate 
	following the call instruction is also pushed onto the stack 
	(this is essentially the address of the instruction pointer 
	plus one meaningful instruction).  
	
	on FAILURE, the instruction pointer is moved past the template 
	used by the jmp instruction: ce->c.ip = ce->c.ip + s + 1, and 
	the ip will not be pushed onto the stack. if the call instruction 
	is not followed by a template, it will push the address of the 
	instruction pointer + 1 onto the stack.
	**/
    
	final void call()
    {
		System.out.println("call");
        push(ip);
        ip = search(ip, SEARCH_CLOSEST);
		doRegs();
    }

	
	/**
	this instruction subtracts the value in the b register 
	from the value in the a register, placing the result in 
	the c register.  There are no conditions under which this 
	instruction fails.
	**/

    final void sub_cab()
    {
		System.out.println("sub_cab");
        c = a - b;
		doRegs();
    }


	/**
	this instruction causes the value in the a register to be 
	pushed onto the stack, and the stack pointer to be 
	incremented (modulus STACK_SIZE). there are no conditions 
	under which this instruction fails.
	**/
    final void push_a()
    {
		System.out.println("push_a");
        push(a);
    }


	/**
     this instruction causes the value in the b register to be 
	 pushed onto the stack, and the stack pointer to be 
	 incremented (modulus STACK_SIZE). there are no conditions 
	 under which this instruction fails.
	**/
    
	final void push_b()
    {
		System.out.println("push_b");
        push(b);
    }


	/**
	this instruction causes the value in the c register to be 
	pushed onto the stack, and the stack pointer to be 
	incremented (modulus STACK_SIZE). there are no conditions 
	under which this instruction fails.
	**/

    final void push_c()
    {
		System.out.println("push_c");
        push(c);
    }


	/**
	this instruction causes the value in the d register to be 
	pushed onto the stack, and the stack pointer to be 
	incremented (modulus STACK_SIZE). there are no conditions 
	under which this instruction fails.
	**/

    final void push_d()
    {
		System.out.println("push_d");
        push(d);
    }


	/**
	this instruction causes the value at the top of 
	the stack to be popped into the a register and the 
	stack pointer to be decremented (modulus STACK_SIZE).  
	There are no conditions under which this instruction fails.
	**/

    final void pop_a()
    {
		System.out.println("pop_a");
        a = pop();
    }


	/**
	this instruction causes the value at the top of 
	the stack to be popped into the b register and the 
	stack pointer to be decremented (modulus STACK_SIZE).  
	There are no conditions under which this instruction fails.
	**/

    final void pop_b()
    {
		System.out.println("pop_b");
        b = pop();
    }


	/**
	this instruction causes the value at the top of 
	the stack to be popped into the c register and the 
	stack pointer to be decremented (modulus STACK_SIZE).  
	There are no conditions under which this instruction fails.
	**/

    final void pop_c()
    {
		System.out.println("pop_c");
        c = pop();
		doRegs();
    }

	/**
	this instruction causes the value at the top of 
	the stack to be popped into the d register and the 
	stack pointer to be decremented (modulus STACK_SIZE).  
	There are no conditions under which this instruction fails.
	**/
	
    final void pop_d()
    {
		System.out.println("pop_d");
        d = pop();
    }


	/**
     This instruction causes the a register to contain 
	 the address of the instruction following the nearest 
	 occurrence of the template complementary to the template 
	 that follows the adr instruction.
	**/

    final void adr()
    {
		System.out.println("adr");
        a = search(ip, SEARCH_CLOSEST);  // find the nearest template, search bi-directionally
		doRegs();
    }


	void allocFunction(int i)
    //CPU allocFunction(int i)
    {
/**        cpu.dontReap = true;
        CPU cPU = new CPU(cpu.pool, cpu.sibsPool, i);
        cpu.dontReap = false;
        return cPU;
		**/
    }

	public void status()
	{
		System.out.print(">>id:" + cpu.id + " ip:" + ip + " a:" + a + " b:" + b + " c:" + c + " d:" + d + " ->  ");
	}

    public void run()
    {
		status();

        switch (fetch())
        {
        case 0x00: nop0();	return;
        case 0x01: nop1();	return;
        case 0x02: or1();	return;
        case 0x03: shl();	return;
        case 0x04: zero();	return;
        case 0x05: if_cz(); return;
        case 0x06: sub_cab(); return;
        case 0x07: sub_aac(); return;
        case 0x08: inc_a();  return;
        case 0x09: inc_b();  return;
        case 0x0a: dec_c();  return;
        case 0x0b: inc_c();  return;
        case 0x0c: push_a(); return;
        case 0x0d: push_b(); return;
        case 0x0e: push_c(); return;
        case 0x0f: push_d(); return;
        case 0x10: pop_a(); return;
        case 0x11: pop_b(); return;
        case 0x12: pop_c(); return;
        case 0x13: pop_d(); return;
        case 0x14: jmp();	return;
        case 0x15: jmpb();	return;
        case 0x16: call();  return;
        case 0x17: ret(); 	return;
        case 0x18: mov_cd(); return;
        case 0x19: mov_ab(); return;
        case 0x1a: mov_iba(); return;
        case 0x1b: adr();	return;
        case 0x1c: adrb();	return;
        case 0x1d: adrf();	return;
        case 0x1e: alloc();	return; /** mal **/
        case 0x1f: divide();  break;
        default:
        }
		
        return;
    }


}

/**
 case 0x00: nop_0(ci); break; // no operation 
case 0x01: nop_1(ci); break; // no operation
case 0x02: or1(ci); break; // flip low order bit of cx, cx ^= 1 
case 0x03: shl(ci); break; // shift left cx register, cx <<= 1 
case 0x04: zero(ci); break; // set cx register to zero, cx = 0 
case 0x05: if_cz(ci); break; // if cx==0 execute next instruction 
case 0x06: sub_ab(ci); break; // subtract bx from ax, cx = ax - bx 
case 0x07: sub_ac(ci); break; // subtract cx from ax, ax = ax - cx 
case 0x08: inc_a(ci); break; // increment ax, ax = ax + 1 
case 0x09: inc_b(ci); break; // increment bx, bx = bx + 1 
case 0x0a: dec_c(ci); break; // decrement cx, cx = cx - 1 
case 0x0b: inc_c(ci); break; // increment cx, cx = cx + 1 
case 0x0c: push_ax(ci); break; // push ax on stack 
case 0x0d: push_bx(ci); break; // push bx on stack 
case 0x0e: push_cx(ci); break; // push cx on stack 
case 0x0f: push_dx(ci); break; // push dx on stack 
case 0x10: pop_ax(ci); break; // pop top of stack into ax 
case 0x11: pop_bx(ci); break; // pop top of stack into bx 
case 0x12: pop_cx(ci); break; // pop top of stack into cx 
case 0x13: pop_dx(ci); break; // pop top of stack into dx 
case 0x14: jmp(ci); break; // move ip to template 
case 0x15: jmpb(ci); break; // move ip backward to template 
case 0x16: call(ci); break; // call a procedure 
case 0x17: ret(ci); break; // return from a procedure 
case 0x18: mov_cd(ci); break; // move cx to dx, dx = cx 
case 0x19: mov_ab(ci); break; // move ax to bx, bx = ax 
case 0x1a: mov_iab(ci); break; // move instruction at address in bx to address in ax 
case 0x1b: adr(ci); break; // address of nearest template to ax 
case 0x1c: adrb(ci); break; // search backward for template 
case 0x1d: adrf(ci); break; // search forward for template 
case 0x1e: mal(ci); break; // allocate memory for daughter cell 
case 0x1f: divide(ci); break; // cell division 
**/