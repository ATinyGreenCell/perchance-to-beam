
/*

  the machine in the garden

  file: LLIterator.java
  created March, 1997 by brian o bush, gearhead

*/

public class LLIterator implements Cloneable
{
    private LinkedList list_;
    private long serialNo_;
    private LLNode node_;

    public final Object prevElement()
    {
        Object object = node_.element();
        prev();
        return object;
    }

    public final void prev()
    {
        node_ = node_.prev();
    }

    final LinkedList list()
    {
        return list_;
    }

    LLIterator(LinkedList linkedList, LLNode lLNode, long i)
    {
        list_ = linkedList;
        node_ = lLNode;
        serialNo_ = i;
    }

    public final Object clone()
    {
        return new LLIterator(list_, node_, serialNo_);
    }

    final LLNode node()
    {
        return node_;
    }

    final void node(LLNode lLNode)
    {
        node_ = lLNode;
    }

    public final long serialNo()
    {
        return serialNo_;
    }

    public final void serialNo(long i)
    {
        serialNo_ = i;
    }

    public final void next()
    {
        node_ = node_.next();
    }

    public final LLIterator duplicateNext()
    {
        LLNode lLNode;
        if (node_ != null)
            lLNode = node_.next();
        else
            lLNode = null;
        return new LLIterator(list_, lLNode, serialNo_);
    }

    public final boolean hasMoreElements()
    {
        if (node_ == null)
            return false;
        else
            return true;
    }

    public final Object element()
    {
        return node_.element();
    }

    public final Object nextElement()
    {
        Object object = node_.element();
        next();
        return object;
    }
}
